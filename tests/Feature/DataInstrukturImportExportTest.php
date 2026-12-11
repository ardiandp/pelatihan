<?php

namespace Tests\Feature;

use App\Models\DataInstruktur;
use App\Models\User;
use App\Services\DataInstrukturSpreadsheetService;
use App\Services\SimpleXlsxService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DataInstrukturImportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_data_instruktur_export_template_or_import(): void
    {
        $this->get(route('data-instruktur.export'))->assertRedirect(route('login'));
        $this->get(route('data-instruktur.template'))->assertRedirect(route('login'));
        $this->post(route('data-instruktur.import'), [])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_download_data_instruktur_import_template_matching_database_columns(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(route('data-instruktur.template'));
        $response->assertOk();

        $this->assertStringContainsString(
            'template-import-data-instruktur.xlsx',
            (string) $response->headers->get('Content-Disposition'),
        );

        $tempPath = tempnam(sys_get_temp_dir(), 'tpl_di_instruktur').'.xlsx';
        file_put_contents($tempPath, $response->getContent());

        try {
            $rows = app(SimpleXlsxService::class)->readSpreadsheet($tempPath, 'xlsx');
            $this->assertSame(DataInstrukturSpreadsheetService::COLUMNS, $rows[0] ?? []);
        } finally {
            @unlink($tempPath);
        }
    }

    public function test_authenticated_user_can_export_and_import_xlsx_and_csv(): void
    {
        $this->actingAs(User::factory()->create());

        DataInstruktur::create([
            'email' => 'budi.santoso@example.com',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '1234567890123456',
            'tanggal_mulai_pelatihan' => '2026-12-01',
            'tanggal_selesai_pelatihan' => '2026-12-31',
            'peran' => 'PIC',
        ]);

        $exportResponse = $this->get(route('data-instruktur.export'));
        $exportResponse->assertOk();

        $exportPath = tempnam(sys_get_temp_dir(), 'exp_di_instruktur').'.xlsx';
        file_put_contents($exportPath, $exportResponse->getContent());

        try {
            $exportedRows = app(SimpleXlsxService::class)->readSpreadsheet($exportPath, 'xlsx');

            $this->assertCount(2, $exportedRows);
            $this->assertSame(DataInstrukturSpreadsheetService::COLUMNS, $exportedRows[0]);
            $this->assertSame([
                'budi.santoso@example.com',
                'Budi Santoso',
                '1234567890123456',
                '',
                '',
                '2026-12-01',
                '2026-12-31',
                'PIC',
                '',
                '',
                '',
            ], $exportedRows[1]);
        } finally {
            @unlink($exportPath);
        }

        // Excel serial 46371 corresponds to 2026-12-15.
        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    DataInstrukturSpreadsheetService::COLUMNS,
                    [
                        'budi.santoso2@example.com',
                        'Budi Santoso 2',
                        '1234567890123457',
                        'BCA',
                        '0987654321',
                        '46371',
                        '46387',
                        'Instruktur',
                        '',
                        '',
                        '',
                    ],
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('data-instruktur.xlsx', $xlsxBinary);

        $this->post(route('data-instruktur.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('data-instruktur.index'))
            ->assertSessionHas('status', '1 data Instruktur/PIC berhasil diimport.');

        $importedXlsx = DataInstruktur::query()->where('email', 'budi.santoso2@example.com')->firstOrFail();
        $this->assertSame('Budi Santoso 2', $importedXlsx->nama_lengkap);
        $this->assertSame('2026-12-15', $importedXlsx->tanggal_mulai_pelatihan->format('Y-m-d'));
        $this->assertSame('2026-12-31', $importedXlsx->tanggal_selesai_pelatihan->format('Y-m-d'));

        $csvRow = [
            'budi.santoso3@example.com',
            'Budi Santoso 3',
            '1234567890123458',
            '',
            '',
            '20/12/2026',
            '25/12/2026',
            'Instruktur',
            '',
            '',
            '',
        ];

        $csvContent = implode("\n", [
            implode(',', DataInstrukturSpreadsheetService::COLUMNS),
            implode(',', $csvRow),
        ]);

        $csvFile = UploadedFile::fake()->createWithContent('data-instruktur.csv', $csvContent);

        $this->post(route('data-instruktur.import'), ['file' => $csvFile])
            ->assertRedirect(route('data-instruktur.index'))
            ->assertSessionHas('status', '1 data Instruktur/PIC berhasil diimport.');

        $importedCsv = DataInstruktur::query()->where('email', 'budi.santoso3@example.com')->firstOrFail();
        $this->assertSame('Budi Santoso 3', $importedCsv->nama_lengkap);
        $this->assertSame('2026-12-20', $importedCsv->tanggal_mulai_pelatihan->format('Y-m-d'));
    }

    public function test_import_data_instruktur_rejects_invalid_rows_without_partial_insert(): void
    {
        $this->actingAs(User::factory()->create());

        $xlsxBinary = app(SimpleXlsxService::class)->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [
                    DataInstrukturSpreadsheetService::COLUMNS,
                    [
                        'budi.santoso4@example.com',
                        'Budi Santoso 4',
                        '123',
                        '',
                        '',
                        '2026-12-01',
                        '2026-12-31',
                        'PIC',
                        '',
                        '',
                        '',
                    ],
                ],
            ],
        ]);

        $xlsxFile = UploadedFile::fake()->createWithContent('invalid-data-instruktur.xlsx', $xlsxBinary);

        $this->from(route('data-instruktur.index'))
            ->post(route('data-instruktur.import'), ['file' => $xlsxFile])
            ->assertRedirect(route('data-instruktur.index'))
            ->assertSessionHasErrors(['import_errors']);

        $this->assertDatabaseMissing('data_instruktur', [
            'email' => 'budi.santoso4@example.com',
        ]);
    }
}
