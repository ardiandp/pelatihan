<?php

namespace Tests\Feature;

use App\Models\CalonPesertaPelatihan;
use App\Models\User;
use App\Services\CalonPesertaPelatihanSpreadsheetService;
use App\Services\SimpleXlsxService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CalonPesertaPelatihanTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_manage_calon_peserta_pelatihan(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('calon-peserta-pelatihan.index'))
            ->assertOk()
            ->assertSeeText('Calon Peserta Pelatihan')
            ->assertSeeText('Belum ada data calon peserta pelatihan.')
            ->assertSee(route('calon-peserta-pelatihan.index'));

        $this->get(route('calon-peserta-pelatihan.create'))->assertOk();

        $this->post(route('calon-peserta-pelatihan.store'), $this->participantData())
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status');

        $participant = CalonPesertaPelatihan::query()->where('nik', '367109580296002')->firstOrFail();
        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'id' => $participant->id,
            'nomor_hp' => '089676884772',
        ]);

        $this->get(route('calon-peserta-pelatihan.index'))
            ->assertOk()
            ->assertSeeText('Nadya Ramadhanti')
            ->assertSee(route('calon-peserta-pelatihan.show', $participant));
        $this->get(route('calon-peserta-pelatihan.show', $participant))
            ->assertOk()
            ->assertSeeText('Tangerang')
            ->assertSeeText('SMA');
        $this->get(route('calon-peserta-pelatihan.edit', $participant))->assertOk();

        $updatedData = $this->participantData([
            'nama' => 'Nadya Ramadhanti Updated',
            'tanggal_lahir' => '1996-02-19',
        ]);
        $this->put(route('calon-peserta-pelatihan.update', $participant), $updatedData)
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'id' => $participant->id,
            'nama' => 'Nadya Ramadhanti Updated',
        ]);
        $this->assertSame('1996-02-19', $participant->fresh()->tanggal_lahir);

        $this->delete(route('calon-peserta-pelatihan.destroy', $participant))
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('calon_peserta_pelatihan', ['id' => $participant->id]);
    }

    public function test_duplicate_nik_and_email_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $participant = CalonPesertaPelatihan::query()->create($this->participantData());

        $this->from(route('calon-peserta-pelatihan.create'))
            ->post(route('calon-peserta-pelatihan.store'), $this->participantData([
                'nama' => 'Peserta Lain',
            ]))
            ->assertRedirect(route('calon-peserta-pelatihan.create'))
            ->assertSessionHasErrors(['nik', 'email']);

        $this->put(route('calon-peserta-pelatihan.update', $participant), $this->participantData([
            'email' => 'peserta-lain@example.com',
            'nik' => '367109580296003',
        ]))->assertRedirect(route('calon-peserta-pelatihan.index'));

        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'id' => $participant->id,
            'nik' => '367109580296003',
            'email' => 'peserta-lain@example.com',
        ]);
    }

    public function test_guest_cannot_access_calon_peserta_pelatihan(): void
    {
        $this->get(route('calon-peserta-pelatihan.index'))
            ->assertRedirect(route('login'));
        $this->get(route('calon-peserta-pelatihan.export'))
            ->assertRedirect(route('login'));
        $this->get(route('calon-peserta-pelatihan.template'))
            ->assertRedirect(route('login'));
        $this->post(route('calon-peserta-pelatihan.import'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_download_import_template_matching_database_columns(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(route('calon-peserta-pelatihan.template'));

        $response->assertOk();
        $this->assertStringContainsString(
            'template-import-calon-peserta-pelatihan.xlsx',
            (string) $response->headers->get('Content-Disposition'),
        );

        $tempPath = tempnam(sys_get_temp_dir(), 'tpl_').'.xlsx';
        file_put_contents($tempPath, $response->getContent());

        try {
            $rows = app(SimpleXlsxService::class)->readSpreadsheet($tempPath, 'xlsx');
            $this->assertSame(CalonPesertaPelatihanSpreadsheetService::COLUMNS, $rows[0] ?? []);
        } finally {
            @unlink($tempPath);
        }
    }

    public function test_authenticated_user_can_export_and_import_xlsx_and_csv(): void
    {
        $this->actingAs(User::factory()->create());

        CalonPesertaPelatihan::query()->create($this->participantData([
            'ijazah' => 'IJZ-001',
        ]));

        $exportResponse = $this->get(route('calon-peserta-pelatihan.export'));
        $exportResponse->assertOk();

        $exportPath = tempnam(sys_get_temp_dir(), 'exp_').'.xlsx';
        file_put_contents($exportPath, $exportResponse->getContent());

        try {
            $exportedRows = app(SimpleXlsxService::class)->readSpreadsheet($exportPath, 'xlsx');
            $this->assertCount(2, $exportedRows);
            $this->assertSame(CalonPesertaPelatihanSpreadsheetService::COLUMNS, $exportedRows[0]);
            $this->assertSame([
                'Nadya Ramadhanti',
                '367109580296002',
                'Tangerang',
                '1996-02-18',
                'SMA',
                '089676884772',
                'nramadhanti218@gmail.com',
                'Tangerang',
                'IJZ-001',
            ], $exportedRows[1]);
        } finally {
            @unlink($exportPath);
        }

        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    CalonPesertaPelatihanSpreadsheetService::COLUMNS,
                    [
                        'Budi Santoso',
                        '3201011205950001',
                        'Bandung',
                        '35113',
                        'S1',
                        '081234567890',
                        'budi@example.com',
                        'Jl. Asia Afrika No. 1',
                        '',
                    ],
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('peserta.xlsx', $xlsxBinary);

        $this->post(route('calon-peserta-pelatihan.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status', '1 data calon peserta pelatihan berhasil diimport.');

        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'nik' => '3201011205950001',
            'nama' => 'Budi Santoso',
            'nomor_hp' => '081234567890',
            'email' => 'budi@example.com',
            'ijazah' => '',
        ]);
        $budi = CalonPesertaPelatihan::query()->where('nik', '3201011205950001')->firstOrFail();
        $this->assertSame('35113', $budi->tanggal_lahir);

        $csvContent = implode("\n", [
            implode(',', CalonPesertaPelatihanSpreadsheetService::COLUMNS),
            'Siti Aminah,3201011205950002,Jakarta,15/08/1998,D3,081298765432,siti@example.com,"Jl. Sudirman No. 2",IJZ-002',
        ]);
        $csvFile = UploadedFile::fake()->createWithContent('peserta.csv', $csvContent);

        $this->post(route('calon-peserta-pelatihan.import'), ['file' => $csvFile])
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status', '1 data calon peserta pelatihan berhasil diimport.');

        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'nik' => '3201011205950002',
            'ijazah' => 'IJZ-002',
        ]);
        $siti = CalonPesertaPelatihan::query()->where('nik', '3201011205950002')->firstOrFail();
        $this->assertSame('15/08/1998', $siti->tanggal_lahir);
    }

    public function test_import_accepts_only_name_and_preserves_other_values_as_strings(): void
    {
        $this->actingAs(User::factory()->create());
        CalonPesertaPelatihan::query()->create($this->participantData());

        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    CalonPesertaPelatihanSpreadsheetService::COLUMNS,
                    [
                        'Peserta Tanpa Data Lain',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ],
                    [
                        'Peserta Dengan Nilai Bebas',
                        '367109580296002',
                        'Tempat Bebas',
                        'tanggal bukan format tanggal',
                        'Jenjang Bebas',
                        'nomor bebas',
                        'ini bukan email',
                        'Alamat Bebas',
                        '',
                    ],
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('peserta.xlsx', $xlsxBinary);

        $this->post(route('calon-peserta-pelatihan.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status', '2 data calon peserta pelatihan berhasil diimport.');

        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'nama' => 'Peserta Tanpa Data Lain',
            'nik' => '',
            'tanggal_lahir' => '',
            'email' => '',
        ]);
        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'nama' => 'Peserta Dengan Nilai Bebas',
            'nik' => '367109580296002',
            'tanggal_lahir' => 'tanggal bukan format tanggal',
            'email' => 'ini bukan email',
        ]);

        $this->get(route('calon-peserta-pelatihan.index'))
            ->assertOk()
            ->assertSeeText('tanggal bukan format tanggal');

        $rawParticipant = CalonPesertaPelatihan::query()
            ->where('nama', 'Peserta Dengan Nilai Bebas')
            ->firstOrFail();
        $this->get(route('calon-peserta-pelatihan.show', $rawParticipant))
            ->assertOk()
            ->assertSeeText('tanggal bukan format tanggal');
    }

    public function test_calon_peserta_page_filters_rows_by_search(): void
    {
        $this->actingAs(User::factory()->create());

        CalonPesertaPelatihan::create($this->participantData());
        CalonPesertaPelatihan::create($this->participantData([
            'nama' => 'Tono Wibowo',
            'nik' => '1234567890123456',
            'email' => 'tono.wibowo@example.com',
        ]));

        $this->get(route('calon-peserta-pelatihan.index', ['search' => 'Nadya']))
            ->assertOk()
            ->assertSeeText('Nadya Ramadhanti')
            ->assertDontSeeText('Tono Wibowo');
    }

    /**
     * @return array<string, string>
     */
    private function participantData(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Nadya Ramadhanti',
            'nik' => '367109580296002',
            'tempat_lahir' => 'Tangerang',
            'tanggal_lahir' => '1996-02-18',
            'pendidikan_terakhir' => 'SMA',
            'nomor_hp' => '089676884772',
            'email' => 'nramadhanti218@gmail.com',
            'alamat' => 'Tangerang',
            'ijazah' => '',
        ], $overrides);
    }
}
