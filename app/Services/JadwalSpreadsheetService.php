<?php

namespace App\Services;

use App\Models\Jadwal;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class JadwalSpreadsheetService
{
    /**
     * Exact database column order used for export and import template.
     *
     * @var array<int, string>
     */
    public const COLUMNS = [
        'kode_kelas',
        'kode_voucher',
        'nomor_rekening_siswa',
        'bank_siswa',
        'asal_organisasi',
        'alamat',
        'peserta',
        'tanggal',
        'pic',
        'rekening_pic',
        'bank_pic',
        'no_telpon_pic',
        'instruktur',
        'rekening_instruktur',
        'bank_instruktur',
        'no_telpon_instruktur',
    ];

    /**
     * @var array<int, string>
     */
    private const REQUIRED_COLUMNS = [
        'kode_kelas',
        'tanggal',
    ];

    /**
     * @var array<string, string>
     */
    private const HEADER_ALIASES = [
        'no_rekening_siswa' => 'nomor_rekening_siswa',
        'rekening_siswa' => 'nomor_rekening_siswa',
        'nomor_rekening_pic' => 'rekening_pic',
        'no_rekening_pic' => 'rekening_pic',
        'no_telepon_pic' => 'no_telpon_pic',
        'nomor_hp_pic' => 'no_telpon_pic',
        'telepon_pic' => 'no_telpon_pic',
        'nomor_rekening_instruktur' => 'rekening_instruktur',
        'no_rekening_instruktur' => 'rekening_instruktur',
        'no_telepon_instruktur' => 'no_telpon_instruktur',
        'nomor_hp_instruktur' => 'no_telpon_instruktur',
        'telepon_instruktur' => 'no_telpon_instruktur',
    ];

    /**
     * @var array<int, string>
     */
    private const NULLABLE_COLUMNS = [
        'kode_voucher',
        'nomor_rekening_siswa',
        'bank_siswa',
        'asal_organisasi',
        'alamat',
        'peserta',
        'pic',
        'rekening_pic',
        'bank_pic',
        'no_telpon_pic',
        'instruktur',
        'rekening_instruktur',
        'bank_instruktur',
        'no_telpon_instruktur',
    ];

    public function __construct(
        private readonly SimpleXlsxService $xlsxService,
    ) {}

    public function buildTemplateWorkbook(): string
    {
        $guideRows = [
            ['Kolom', 'Status', 'Format / Keterangan', 'Contoh'],
            ['kode_kelas', 'Wajib', 'Teks kode kelas, maks 255 karakter', 'KLS-2026-01'],
            ['kode_voucher', 'Opsional', 'Teks kode voucher, maks 255 karakter', 'VCR-001'],
            ['nomor_rekening_siswa', 'Opsional', 'Teks nomor rekening siswa, maks 50 karakter', '1234567890'],
            ['bank_siswa', 'Opsional', 'Nama bank siswa, maks 100 karakter', 'BRI'],
            ['asal_organisasi', 'Opsional', 'Nama asal organisasi/instansi, maks 255 karakter', 'LPK Nusantara'],
            ['alamat', 'Opsional', 'Teks alamat lengkap', 'Jl. Merdeka No. 10, Jakarta'],
            ['peserta', 'Opsional', 'Nama peserta, maks 255 karakter', 'Nadya Ramadhanti'],
            ['tanggal', 'Wajib', 'Format YYYY-MM-DD (atau DD/MM/YYYY)', '2026-12-15'],
            ['pic', 'Opsional', 'Nama PIC, maks 255 karakter', 'Budi Santoso'],
            ['rekening_pic', 'Opsional', 'Teks nomor rekening PIC, maks 50 karakter', '0987654321'],
            ['bank_pic', 'Opsional', 'Nama bank PIC, maks 100 karakter', 'BCA'],
            ['no_telpon_pic', 'Opsional', 'Teks nomor telepon PIC, maks 20 karakter', '081234567890'],
            ['instruktur', 'Opsional', 'Nama instruktur, maks 255 karakter', 'Siti Aminah'],
            ['rekening_instruktur', 'Opsional', 'Teks nomor rekening instruktur, maks 50 karakter', '1122334455'],
            ['bank_instruktur', 'Opsional', 'Nama bank instruktur, maks 100 karakter', 'Mandiri'],
            ['no_telpon_instruktur', 'Opsional', 'Teks nomor telepon instruktur, maks 20 karakter', '089876543210'],
        ];

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [self::COLUMNS],
                'widths' => [18, 18, 24, 16, 24, 30, 24, 15, 22, 20, 16, 18, 22, 22, 16, 20],
                'textColumns' => [2, 7, 9, 11, 13, 15],
                'preformatRows' => 200,
            ],
            [
                'name' => 'Petunjuk Pengisian',
                'rows' => $guideRows,
                'widths' => [24, 12, 46, 28],
                'textColumns' => [3],
            ],
        ]);
    }

    public function buildExportWorkbook(): string
    {
        $rows = [self::COLUMNS];

        $schedules = Jadwal::query()
            ->orderBy('id')
            ->get();

        foreach ($schedules as $item) {
            $rows[] = [
                $item->kode_kelas,
                $item->kode_voucher ?? '',
                $item->nomor_rekening_siswa ?? '',
                $item->bank_siswa ?? '',
                $item->asal_organisasi ?? '',
                $item->alamat ?? '',
                $item->peserta ?? '',
                $item->tanggal?->format('Y-m-d') ?? '',
                $item->pic ?? '',
                $item->rekening_pic ?? '',
                $item->bank_pic ?? '',
                $item->no_telpon_pic ?? '',
                $item->instruktur ?? '',
                $item->rekening_instruktur ?? '',
                $item->bank_instruktur ?? '',
                $item->no_telpon_instruktur ?? '',
            ];
        }

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Jadwal Pelatihan',
                'rows' => $rows,
                'widths' => [18, 18, 24, 16, 24, 30, 24, 15, 22, 20, 16, 18, 22, 22, 16, 20],
                'textColumns' => [2, 7, 9, 11, 13, 15],
            ],
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function importFromFile(UploadedFile $file): int
    {
        $parsed = $this->xlsxService->readUploadedRows(
            $file,
            self::COLUMNS,
            self::REQUIRED_COLUMNS,
            self::HEADER_ALIASES,
        );

        $validatedRows = [];
        $errors = [];

        foreach ($parsed['rows'] as $index => $rawRow) {
            $excelRowNumber = $index + 2;
            $mapped = $this->xlsxService->extractRowData(
                $rawRow,
                $parsed['headerMap'],
                self::COLUMNS,
                [
                    'nomor_rekening_siswa',
                    'rekening_pic',
                    'no_telpon_pic',
                    'rekening_instruktur',
                    'no_telpon_instruktur',
                ],
            );

            if ($this->xlsxService->isRowEmpty($mapped)) {
                continue;
            }

            $mapped['tanggal'] = $this->xlsxService->normalizeDate($mapped['tanggal']);

            $validator = Validator::make($mapped, [
                'kode_kelas' => ['required', 'string', 'max:255'],
                'kode_voucher' => ['nullable', 'string', 'max:255'],
                'nomor_rekening_siswa' => ['nullable', 'string', 'max:50'],
                'bank_siswa' => ['nullable', 'string', 'max:100'],
                'asal_organisasi' => ['nullable', 'string', 'max:255'],
                'alamat' => ['nullable', 'string'],
                'peserta' => ['nullable', 'string', 'max:255'],
                'tanggal' => ['required', 'date_format:Y-m-d'],
                'pic' => ['nullable', 'string', 'max:255'],
                'rekening_pic' => ['nullable', 'string', 'max:50'],
                'bank_pic' => ['nullable', 'string', 'max:100'],
                'no_telpon_pic' => ['nullable', 'string', 'max:20'],
                'instruktur' => ['nullable', 'string', 'max:255'],
                'rekening_instruktur' => ['nullable', 'string', 'max:50'],
                'bank_instruktur' => ['nullable', 'string', 'max:100'],
                'no_telpon_instruktur' => ['nullable', 'string', 'max:20'],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$excelRowNumber}: {$message}";
                }
            }

            foreach (self::NULLABLE_COLUMNS as $nullableColumn) {
                if ($mapped[$nullableColumn] === '') {
                    $mapped[$nullableColumn] = null;
                }
            }

            $validatedRows[] = $mapped;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages([
                'import_errors' => $errors,
            ]);
        }

        if ($validatedRows === []) {
            throw ValidationException::withMessages([
                'file' => ['File import tidak memiliki baris data untuk disimpan.'],
            ]);
        }

        DB::transaction(function () use ($validatedRows): void {
            foreach ($validatedRows as $row) {
                Jadwal::create($row);
            }
        });

        return count($validatedRows);
    }
}
