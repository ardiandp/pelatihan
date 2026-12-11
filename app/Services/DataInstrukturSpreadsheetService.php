<?php

namespace App\Services;

use App\Models\DataInstruktur;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DataInstrukturSpreadsheetService
{
    /**
     * Exact database column order used for export and import template.
     *
     * @var array<int, string>
     */
    public const COLUMNS = [
        'email',
        'nama_lengkap',
        'nik',
        'nama_bank',
        'no_rekening',
        'tanggal_mulai_pelatihan',
        'tanggal_selesai_pelatihan',
        'peran',
        'upload_ktp',
        'upload_npwp',
        'upload_buku_tabungan',
    ];

    /**
     * @var array<int, string>
     */
    private const REQUIRED_COLUMNS = [
        'email',
        'nama_lengkap',
        'nik',
        'tanggal_mulai_pelatihan',
        'tanggal_selesai_pelatihan',
        'peran',
    ];

    /**
     * @var array<string, string>
     */
    private const HEADER_ALIASES = [
        'nama' => 'nama_lengkap',
        'tanggal_mulai' => 'tanggal_mulai_pelatihan',
        'tanggal_selesai' => 'tanggal_selesai_pelatihan',
    ];

    /**
     * @var array<int, string>
     */
    private const NULLABLE_COLUMNS = [
        'nama_bank',
        'no_rekening',
        'upload_ktp',
        'upload_npwp',
        'upload_buku_tabungan',
    ];

    public function __construct(
        private readonly SimpleXlsxService $xlsxService,
    ) {}

    public function buildTemplateWorkbook(): string
    {
        $guideRows = [
            ['Kolom', 'Status', 'Format / Keterangan', 'Contoh'],
            ['email', 'Wajib', 'Alamat email, maks 150 karakter', 'budi.santoso@example.com'],
            ['nama_lengkap', 'Wajib', 'Teks nama lengkap, maks 150 karakter', 'Budi Santoso'],
            ['nik', 'Wajib', 'Teks NIK, harus 16 digit', '1234567890123456'],
            ['nama_bank', 'Opsional', 'Nama bank, maks 100 karakter', 'BCA'],
            ['no_rekening', 'Opsional', 'Teks nomor rekening, maks 50 karakter', '0987654321'],
            ['tanggal_mulai_pelatihan', 'Wajib', 'Format YYYY-MM-DD', '2026-12-01'],
            ['tanggal_selesai_pelatihan', 'Wajib', 'Format YYYY-MM-DD (tidak boleh sebelum tanggal_mulai_pelatihan)', '2026-12-31'],
            ['peran', 'Wajib', 'Instruktur atau PIC', 'PIC'],
            ['upload_ktp', 'Opsional', 'Teks path dokumen KTP (kosongkan jika tidak)', '-'],
            ['upload_npwp', 'Opsional', 'Teks path dokumen NPWP (kosongkan jika tidak)', '-'],
            ['upload_buku_tabungan', 'Opsional', 'Teks path dokumen buku tabungan (kosongkan jika tidak)', '-'],
        ];

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [self::COLUMNS],
                'widths' => [18, 22, 18, 20, 20, 26, 26, 14, 24, 24, 26],
                'textColumns' => [2, 5, 6, 7],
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

        $instruktur = DataInstruktur::query()
            ->orderBy('id')
            ->get();

        foreach ($instruktur as $item) {
            $rows[] = [
                $item->email,
                $item->nama_lengkap,
                $item->nik,
                $item->nama_bank ?? '',
                $item->no_rekening ?? '',
                $item->tanggal_mulai_pelatihan?->format('Y-m-d') ?? '',
                $item->tanggal_selesai_pelatihan?->format('Y-m-d') ?? '',
                $item->peran ?? '',
                $item->upload_ktp ?? '',
                $item->upload_npwp ?? '',
                $item->upload_buku_tabungan ?? '',
            ];
        }

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Data Instruktur/PIC',
                'rows' => $rows,
                'widths' => [18, 22, 18, 20, 20, 26, 26, 14, 24, 24, 26],
                'textColumns' => [2, 5, 6, 7],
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
                ['nik', 'no_rekening'],
            );

            if ($this->xlsxService->isRowEmpty($mapped)) {
                continue;
            }

            $mapped['tanggal_mulai_pelatihan'] = $this->xlsxService->normalizeDate($mapped['tanggal_mulai_pelatihan']);
            $mapped['tanggal_selesai_pelatihan'] = $this->xlsxService->normalizeDate($mapped['tanggal_selesai_pelatihan']);

            $validator = Validator::make($mapped, [
                'email' => ['required', 'email', 'max:150'],
                'nama_lengkap' => ['required', 'string', 'max:150'],
                'nik' => ['required', 'digits:16'],
                'nama_bank' => ['nullable', 'string', 'max:100'],
                'no_rekening' => ['nullable', 'string', 'max:50'],
                'tanggal_mulai_pelatihan' => ['required', 'date_format:Y-m-d'],
                'tanggal_selesai_pelatihan' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai_pelatihan'],
                'peran' => ['required', Rule::in(['Instruktur', 'PIC'])],
                'upload_ktp' => ['nullable', 'string'],
                'upload_npwp' => ['nullable', 'string'],
                'upload_buku_tabungan' => ['nullable', 'string'],
            ], [
                'nik.digits' => 'NIK harus terdiri dari 16 digit.',
                'tanggal_selesai_pelatihan.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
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
                DataInstruktur::create($row);
            }
        });

        return count($validatedRows);
    }
}
