<?php

namespace Tests\Feature;

use App\Models\Peserta;
use App\Models\User;
use App\Services\PesertaSpreadsheetService;
use App\Services\SimpleXlsxService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PesertaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_peserta_export_template_or_import(): void
    {
        $this->get(route('peserta.export'))->assertRedirect(route('login'));
        $this->get(route('peserta.template'))->assertRedirect(route('login'));
        $this->post(route('peserta.import'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_download_import_template_matching_database_columns(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(route('peserta.template'));

        $response->assertOk();
        $this->assertStringContainsString(
            'template-import-peserta.xlsx',
            (string) $response->headers->get('Content-Disposition'),
        );

        $tempPath = tempnam(sys_get_temp_dir(), 'tpl_peserta_').'.xlsx';
        file_put_contents($tempPath, $response->getContent());

        try {
            $rows = app(SimpleXlsxService::class)->readSpreadsheet($tempPath, 'xlsx');
            $this->assertSame(PesertaSpreadsheetService::COLUMNS, $rows[0] ?? []);
        } finally {
            @unlink($tempPath);
        }
    }

    public function test_authenticated_user_can_export_and_import_xlsx_and_csv(): void
    {
        $this->actingAs(User::factory()->create());

        Peserta::create([
            'nama' => 'Nadya Ramadhanti',
            'no_hp_wa' => '081234567890',
            'nik' => '367109580296002',
            'tempat_lahir' => 'Tangerang',
            'tanggal_lahir' => '1996-02-18',
            'email' => 'nramadhanti218@gmail.com',
            'alamat' => 'Tangerang',
            'pendidikan_terakhir' => 'SMA',
            'no_ijasah' => 'IJZ-001',
            'bersedia_ikut_pelatihan' => true,
            'join_group_wa' => false,
            'verifikasi' => 'Pending',
        ]);

        $exportResponse = $this->get(route('peserta.export'));
        $exportResponse->assertOk();

        $exportPath = tempnam(sys_get_temp_dir(), 'exp_peserta_').'.xlsx';
        file_put_contents($exportPath, $exportResponse->getContent());

        try {
            $exportedRows = app(SimpleXlsxService::class)->readSpreadsheet($exportPath, 'xlsx');
            $this->assertCount(2, $exportedRows);
            $this->assertSame(PesertaSpreadsheetService::COLUMNS, $exportedRows[0]);
            $this->assertSame([
                'Nadya Ramadhanti',
                '081234567890',
                '367109580296002',
                'Tangerang',
                '1996-02-18',
                'nramadhanti218@gmail.com',
                'Tangerang',
                'SMA',
                'IJZ-001',
                '',
                '',
                '',
                'true',
                'false',
                'Pending',
            ], $exportedRows[1]);
        } finally {
            @unlink($exportPath);
        }

        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    PesertaSpreadsheetService::COLUMNS,
                    array_values($this->pesertaRowData()),
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('peserta.xlsx', $xlsxBinary);

        $this->post(route('peserta.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('peserta.index'))
            ->assertSessionHas('status', '1 data peserta berhasil diimport.');

        $this->assertDatabaseHas('peserta', [
            'nik' => '3201011205950001',
            'nama' => 'Budi Santoso',
        ]);

        $imported = Peserta::query()->where('nik', '3201011205950001')->firstOrFail();
        $this->assertSame('Budi Santoso', $imported->nama);
        $this->assertSame('081234567891', $imported->no_hp_wa);
        $this->assertTrue($imported->bersedia_ikut_pelatihan);
        $this->assertFalse($imported->join_group_wa);
        $this->assertSame('Pending', $imported->verifikasi);

        $csvRow = [
            'Siti Aminah',
            '081234567892',
            '3201011205950002',
            'Jakarta',
            '1998-04-20',
            'siti@example.com',
            'Jl. Asia Afrika No. 1',
            'S1',
            'IJZ-003',
            '',
            '',
            '',
            'true',
            'false',
            '',
        ];

        $csvContent = implode("\n", [
            implode(',', PesertaSpreadsheetService::COLUMNS),
            implode(',', $csvRow),
        ]);

        $csvFile = UploadedFile::fake()->createWithContent('peserta.csv', $csvContent);

        $this->post(route('peserta.import'), ['file' => $csvFile])
            ->assertRedirect(route('peserta.index'))
            ->assertSessionHas('status', '1 data peserta berhasil diimport.');

        $this->assertDatabaseHas('peserta', [
            'nik' => '3201011205950002',
            'nama' => 'Siti Aminah',
        ]);
    }

    public function test_import_peserta_rejects_invalid_rows_without_partial_insert(): void
    {
        $this->actingAs(User::factory()->create());

        $invalidRow = $this->pesertaRowData([
            'nik' => '123',
        ]);

        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    PesertaSpreadsheetService::COLUMNS,
                    array_values($this->pesertaRowData()),
                    array_values($invalidRow),
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('invalid-peserta.xlsx', $xlsxBinary);

        $this->from(route('peserta.index'))
            ->post(route('peserta.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('peserta.index'))
            ->assertSessionHasErrors(['import_errors']);

        $this->assertDatabaseMissing('peserta', [
            'nik' => '3201011205950001',
        ]);
    }

    public function test_import_peserta_requires_required_columns_in_header(): void
    {
        $this->actingAs(User::factory()->create());

        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    ['nama', 'nik'],
                    ['Budi Santoso', '3201011205950001'],
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('bad-header.xlsx', $xlsxBinary);

        $this->from(route('peserta.index'))
            ->post(route('peserta.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('peserta.index'))
            ->assertSessionHasErrors('file');
    }

    public function test_guest_can_access_input_data_form(): void
    {
        $this->get(route('input-data-peserta'))->assertOk();
    }

    public function test_authenticated_user_can_view_input_data_form_and_save_participant(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('input-data-peserta'))
            ->assertOk();

        $data = [
            'nama' => 'Budi Santoso',
            'no_hp_wa' => '081234567893',
            'nik' => '3201011205950003',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1998-05-20',
            'email' => 'budi2@example.com',
            'alamat' => 'Jl. Asia Afrika No. 2',
            'pendidikan_terakhir' => 'S1',
            'no_ijasah' => 'IJZ-003',
            'bersedia_ikut_pelatihan' => '1',
            'join_group_wa' => '0',
        ];

        $this->post(route('input-data-peserta.store'), $data)
            ->assertRedirect(route('peserta.index'))
            ->assertSessionHas('status', 'Data peserta berhasil ditambahkan.');

        $this->assertDatabaseHas('peserta', [
            'nik' => '3201011205950003',
            'nama' => 'Budi Santoso',
        ]);
    }

    /**
     * @return array<int, string|null>
     */
    private function pesertaRowData(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso',
            'no_hp_wa' => '081234567891',
            'nik' => '3201011205950001',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1998-03-15',
            'email' => 'budi@example.com',
            'alamat' => 'Jl. Asia Afrika No. 1',
            'pendidikan_terakhir' => 'D2',
            'no_ijasah' => 'IJZ-002',
            'scan_ijazah_sma' => '',
            'foto_ktp' => '',
            'scan_siap_kerja' => '',
            'bersedia_ikut_pelatihan' => 'true',
            'join_group_wa' => 'false',
            'verifikasi' => '',
        ], $overrides);
    }
}
