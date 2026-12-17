<?php

namespace App\Services;

use App\Models\Peserta;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PesertaSpreadsheetService
{
    /**
     * Exact database column order used for export and import template.
     *
     * @var array<int, string>
     */
    public const COLUMNS = [
        'nama',
        'no_hp_wa',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'alamat',
        'pendidikan_terakhir',
        'no_ijasah',
        'scan_ijazah_sma',
        'foto_ktp',
        'scan_siap_kerja',
        'bersedia_ikut_pelatihan',
        'join_group_wa',
        'verifikasi',
    ];

    /**
     * @var array<int, string>
     */
    private const REQUIRED_COLUMNS = [
        'nama',
        'no_hp_wa',
        'nik',
        'bersedia_ikut_pelatihan',
        'join_group_wa',
    ];

    /**
     * @var array<string, string>
     */
    private const HEADER_ALIASES = [
        'nama_lengkap' => 'nama',
        'no_hp' => 'no_hp_wa',
        'no_telepon' => 'no_hp_wa',
    ];

    /**
     * @var array<int, string>
     */
    private const NULLABLE_COLUMNS = [
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'alamat',
        'pendidikan_terakhir',
        'no_ijasah',
        'scan_ijazah_sma',
        'foto_ktp',
        'scan_siap_kerja',
        'verifikasi',
    ];

    public function __construct(
        private readonly SimpleXlsxService $xlsxService
    ) {}

    /**
     * Membuat file template Excel.
     */
    public function buildTemplateWorkbook(): string
    {
        $guideRows = [
            ['Kolom', 'Status', 'Format / Keterangan', 'Contoh'],
            ['nama', 'Wajib', 'Teks, maks 150 karakter', 'Nadya Ramadhanti'],
            ['no_hp_wa', 'Wajib', 'Teks, maks 20 karakter', '081234567890'],
            ['nik', 'Wajib', 'Teks, harus 16 digit', '367109580296002'],
            ['tempat_lahir', 'Opsional', 'Teks, maks 100 karakter', 'Tangerang'],
            ['tanggal_lahir', 'Opsional', 'Teks, format dd/mm/yyyy atau Y-m-d', '18/02/1996'],
            ['email', 'Opsional', 'Teks, maks 150 karakter', 'email apa adanya'],
            ['alamat', 'Opsional', 'Teks, maks tidak terbatas', 'Jl. Merdeka No. 10, Tangerang'],
            ['pendidikan_terakhir', 'Opsional', 'Teks, maks 50 karakter', 'SMA'],
            ['no_ijasah', 'Opsional', 'Teks, maks 100 karakter', 'IJZ-001'],
            ['scan_ijazah_sma', 'Opsional', 'Teks, maks tidak terbatas', 'Scan Ijazah SMA'],
            ['foto_ktp', 'Opsional', 'Teks, maks tidak terbatas', 'Foto KTP'],
            ['scan_siap_kerja', 'Opsional', 'Teks, maks tidak terbatas', 'Scan Siap Kerja'],
            ['bersedia_ikut_pelatihan', 'Wajib', 'Boolean (true/false)', 'true'],
            ['join_group_wa', 'Wajib', 'Boolean (true/false)', 'false'],
            ['verifikasi', 'Opsional', 'Teks, default Pending', 'Pending'],
        ];

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [self::COLUMNS],
                'widths' => [26, 20, 18, 24, 18, 28, 34, 22, 20, 26, 24, 24, 26, 20, 20],
                'textColumns' => [1, 2],
                'preformatRows' => 200,
            ],
            [
                'name' => 'Petunjuk Pengisian',
                'rows' => $guideRows,
                'widths' => [22, 12, 44, 30],
                'textColumns' => [3],
            ],
        ]);
    }

    /**
     * Membuat file export Excel.
     */
    public function buildExportWorkbook(): string
    {
        $rows = [self::COLUMNS];

        $pesertas = Peserta::query()
            ->orderBy('id')
            ->get();

        foreach ($pesertas as $peserta) {
            $rows[] = [
                $peserta->nama,
                $peserta->no_hp_wa,
                $peserta->nik,
                $peserta->tempat_lahir ?? '',
                $this->exportDateValue($peserta->tanggal_lahir),
                $peserta->email ?? '',
                $peserta->alamat ?? '',
                $peserta->pendidikan_terakhir ?? '',
                $peserta->no_ijasah ?? '',
                $peserta->scan_ijazah_sma ?? '',
                $peserta->foto_ktp ?? '',
                $peserta->scan_siap_kerja ?? '',
                $peserta->bersedia_ikut_pelatihan ? 'true' : 'false',
                $peserta->join_group_wa ? 'true' : 'false',
                $peserta->verifikasi ?? 'Pending',
            ];
        }

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Peserta',
                'rows' => $rows,
                'widths' => [26, 20, 18, 24, 18, 28, 34, 22, 20, 26, 24, 24, 26, 20, 20],
                'textColumns' => [1, 2],
            ],
        ]);
    }

    /**
     * Import data peserta dari Excel.
     *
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
        $seenNik = [];

        foreach ($parsed['rows'] as $index => $rawRow) {
            $excelRowNumber = $index + 2;
            $mapped = $this->xlsxService->extractRowData(
                $rawRow,
                $parsed['headerMap'],
                self::COLUMNS,
            );

            if ($this->xlsxService->isRowEmpty($mapped)) {
                continue;
            }

            // Normalisasi tanggal_lahir (dd/mm/yyyy atau Y-m-d menjadi Y-m-d).
            $mapped['tanggal_lahir'] = $this->xlsxService->normalizeDate(
                (string) ($mapped['tanggal_lahir'] ?? '')
            );

            // Kolom boolean: ubah representasi umum menjadi boolean.
            $mapped['bersedia_ikut_pelatihan'] = $this->toBoolean(
                (string) ($mapped['bersedia_ikut_pelatihan'] ?? '')
            );
            $mapped['join_group_wa'] = $this->toBoolean(
                (string) ($mapped['join_group_wa'] ?? '')
            );

            // Default verifikasi.
            if (($mapped['verifikasi'] ?? '') === '') {
                $mapped['verifikasi'] = 'Pending';
            }

            // Cek duplikasi NIK di dalam file.
            $nik = trim((string) ($mapped['nik'] ?? ''));

            if ($nik !== '' && isset($seenNik[$nik])) {
                $errors[] = "Baris {$excelRowNumber}: NIK {$nik} sudah digunakan.";
            } else {
                $seenNik[$nik] = true;
            }

            $validator = Validator::make($mapped, [
                'nama' => ['required', 'string', 'max:150'],
                'no_hp_wa' => ['nullable', 'string', 'max:20'],
                'nik' => ['required', 'string', 'digits:16', 'unique:peserta,nik'],
                'tempat_lahir' => ['nullable', 'string', 'max:100'],
                'tanggal_lahir' => ['nullable', 'string'],
                'email' => ['nullable', 'email', 'max:150'],
                'alamat' => ['nullable', 'string'],
                'pendidikan_terakhir' => ['nullable', 'string', 'max:50'],
                'no_ijasah' => ['nullable', 'string', 'max:100'],
                'scan_ijazah_sma' => ['nullable', 'string'],
                'foto_ktp' => ['nullable', 'string'],
                'scan_siap_kerja' => ['nullable', 'string'],
                'bersedia_ikut_pelatihan' => ['nullable', 'boolean'],
                'join_group_wa' => ['nullable', 'boolean'],
                'verifikasi' => ['nullable', Rule::in(['Pending', 'Diterima', 'Ditolak'])],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$excelRowNumber}: {$message}";
                }
            }

            foreach (self::NULLABLE_COLUMNS as $nullableColumn) {
                if (($mapped[$nullableColumn] ?? '') === '') {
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

        // Simpan seluruh data dalam satu transaksi.
        DB::transaction(function () use ($validatedRows): void {
            foreach ($validatedRows as $row) {
                Peserta::create($row);
            }
        });

        return count($validatedRows);
    }

    /**
     * Convert common boolean string representations into a boolean.
     */
    private function toBoolean(string $value): bool|string
    {
        $normalized = strtolower(trim($value));

        return match ($normalized) {
            'true', '1', 'yes', 'on' => true,
            'false', '0', 'no', 'off' => false,
            default => $value,
        };
    }

    /**
     * Format a tanggal_lahir value for export.
     */
    private function exportDateValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return (string) $value;
    }
}
