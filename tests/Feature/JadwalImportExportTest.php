<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\User;
use App\Services\JadwalSpreadsheetService;
use App\Services\SimpleXlsxService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class JadwalImportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_jadwal_export_template_or_import(): void
    {
        $this->get(route('jadwal.export'))->assertRedirect(route('login'));
        $this->get(route('jadwal.template'))->assertRedirect(route('login'));
        $this->post(route('jadwal.import'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_download_jadwal_import_template_matching_database(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(route('jadwal.template'));
        $response->assertOk();

        $this->assertStringContainsString(
            'template-import-jadwal.xlsx',
            (string) $response->headers->get('Content-Disposition'),
        );

        $tempPath = tempnam(sys_get_temp_dir(), 'tpl_jadwal_').'.xlsx';
        file_put_contents($tempPath, $response->getContent());

        try {
            $rows = app(SimpleXlsxService::class)->readSpreadsheet($tempPath, 'xlsx');
            $this->assertSame(JadwalSpreadsheetService::COLUMNS, $rows[0] ?? []);
        } finally {
            @unlink($tempPath);
        }
    }

    public function test_authenticated_user_can_export_and_import_jadwal_xlsx_and_csv(): void
    {
        $this->actingAs(User::factory()->create());

        Jadwal::query()->create([
            'kode_kelas' => 'KLS-001',
            'kode_voucher' => 'VCR-001',
            'nomor_rekening_siswa' => '0012345678',
            'bank_siswa' => 'BRI',
            'asal_organisasi' => 'LPK Nusantara',
            'alamat' => 'Jl. Merdeka No. 1',
            'peserta' => 'Nadya Ramadhanti',
            'tanggal' => '2026-12-15',
            'pic' => 'Budi Santoso',
            'rekening_pic' => '0098765432',
            'bank_pic' => 'BCA',
            'no_telpon_pic' => '081234567890',
            'instruktur' => 'Siti Aminah',
            'rekening_instruktur' => '1122334455',
            'bank_instruktur' => 'Mandiri',
            'no_telpon_instruktur' => '089876543210',
        ]);

        $exportResponse = $this->get(route('jadwal.export'));
        $exportResponse->assertOk();

        $exportPath = tempnam(sys_get_temp_dir(), 'exp_jadwal_').'.xlsx';
        file_put_contents($exportPath, $exportResponse->getContent());

        try {
            $exportedRows = app(SimpleXlsxService::class)->readSpreadsheet($exportPath, 'xlsx');
            $this->assertCount(2, $exportedRows);
            $this->assertSame(JadwalSpreadsheetService::COLUMNS, $exportedRows[0]);
            $this->assertSame([
                'KLS-001',
                'VCR-001',
                '0012345678',
                'BRI',
                'LPK Nusantara',
                'Jl. Merdeka No. 1',
                'Nadya Ramadhanti',
                '2026-12-15',
                'Budi Santoso',
                '0098765432',
                'BCA',
                '081234567890',
                'Siti Aminah',
                '1122334455',
                'Mandiri',
                '089876543210',
            ], $exportedRows[1]);
        } finally {
            @unlink($exportPath);
        }

        // Excel serial 46371 corresponds to 2026-12-15.
        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    JadwalSpreadsheetService::COLUMNS,
                    [
                        'KLS-002',
                        '',
                        '0055667788',
                        'BNI',
                        'LPK Harapan',
                        'Jl. Asia Afrika No. 10',
                        'Rudi Hartono',
                        '46371',
                        'Andi Wijaya',
                        '0044332211',
                        'BRI',
                        '081355556666',
                        'Dewi Lestari',
                        '',
                        '',
                        '',
                    ],
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('jadwal.xlsx', $xlsxBinary);

        $this->post(route('jadwal.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('jadwal.index'))
            ->assertSessionHas('status', '1 data jadwal pelatihan berhasil diimport.');

        $this->assertDatabaseHas('jadwal', [
            'kode_kelas' => 'KLS-002',
            'kode_voucher' => null,
            'nomor_rekening_siswa' => '0055667788',
            'no_telpon_pic' => '081355556666',
            'rekening_instruktur' => null,
        ]);
        $importedXlsx = Jadwal::query()->where('kode_kelas', 'KLS-002')->firstOrFail();
        $this->assertSame('2026-12-15', $importedXlsx->tanggal->format('Y-m-d'));

        $csvContent = implode("\n", [
            implode(',', JadwalSpreadsheetService::COLUMNS),
            'KLS-003,VCR-003,99887766,Mandiri,LPK Maju,"Jl. Sudirman No. 5",Tono,20/12/2026,PIC A,123123,BCA,0811223344,Instruktur A,456456,BRI,0899887766',
        ]);
        $csvFile = UploadedFile::fake()->createWithContent('jadwal.csv', $csvContent);

        $this->post(route('jadwal.import'), ['file' => $csvFile])
            ->assertRedirect(route('jadwal.index'))
            ->assertSessionHas('status', '1 data jadwal pelatihan berhasil diimport.');

        $importedCsv = Jadwal::query()->where('kode_kelas', 'KLS-003')->firstOrFail();
        $this->assertSame('2026-12-20', $importedCsv->tanggal->format('Y-m-d'));
        $this->assertSame('VCR-003', $importedCsv->kode_voucher);
    }

    public function test_import_jadwal_rejects_invalid_rows_without_partial_insert(): void
    {
        $this->actingAs(User::factory()->create());

        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    JadwalSpreadsheetService::COLUMNS,
                    [
                        'KLS-VALID',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '2026-12-15',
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
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        'bukan-tanggal',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ],
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('invalid-jadwal.xlsx', $xlsxBinary);

        $this->from(route('jadwal.index'))
            ->post(route('jadwal.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('jadwal.index'))
            ->assertSessionHasErrors(['import_errors']);

        $this->assertDatabaseMissing('jadwal', [
            'kode_kelas' => 'KLS-VALID',
        ]);
    }
}
