<?php

namespace App\Services;

use App\Models\CalonPesertaPelatihan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CalonPesertaPelatihanSpreadsheetService
{
    /**
     * Exact database column order used for export and import template.
     *
     * @var array<int, string>
     */
    public const COLUMNS = [
        'nama',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'pendidikan_terakhir',
        'nomor_hp',
        'email',
        'alamat',
        'ijazah',
    ];

    /**
     * @var array<int, string>
     */
    private const REQUIRED_COLUMNS = [
        'nama',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'pendidikan_terakhir',
        'nomor_hp',
        'email',
        'alamat',
    ];

    /**
     * @var array<string, string>
     */
    private const HEADER_ALIASES = [
        'nama_lengkap' => 'nama',
        'no_hp' => 'nomor_hp',
        'no_telpon' => 'nomor_hp',
        'no_telepon' => 'nomor_hp',
        'alamat_email' => 'email',
        'nomor_ijazah' => 'ijazah',
        'no_ijazah' => 'ijazah',
    ];

    public function __construct(
        private readonly SimpleXlsxService $xlsxService,
    ) {}

    public function buildTemplateWorkbook(): string
    {
        $guideRows = [
            ['Kolom', 'Status', 'Format / Keterangan', 'Contoh'],
            ['nama', 'Wajib', 'Teks, maksimal 255 karakter', 'Nadya Ramadhanti'],
            ['nik', 'Wajib', 'Angka/teks unik, maksimal 16 karakter', '367109580296002'],
            ['tempat_lahir', 'Wajib', 'Teks, maksimal 255 karakter', 'Tangerang'],
            ['tanggal_lahir', 'Wajib', 'Format YYYY-MM-DD (atau DD/MM/YYYY)', '1996-02-18'],
            ['pendidikan_terakhir', 'Wajib', 'Teks, maksimal 255 karakter', 'SMA'],
            ['nomor_hp', 'Wajib', 'Teks nomor HP, maksimal 20 karakter', '089676884772'],
            ['email', 'Wajib', 'Alamat email valid dan unik, maks 255 karakter', 'nramadhanti218@gmail.com'],
            ['alamat', 'Wajib', 'Teks alamat lengkap, maks 255 karakter', 'Jl. Merdeka No. 10, Tangerang'],
            ['ijazah', 'Opsional', 'Nomor/keterangan ijazah, maks 255 karakter', 'IJZ-2014-001'],
        ];

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Template Import',
                'rows' => [self::COLUMNS],
                'widths' => [26, 20, 20, 16, 22, 18, 28, 34, 22],
                'textColumns' => [1, 3, 5, 8],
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

    public function buildExportWorkbook(): string
    {
        $rows = [self::COLUMNS];

        $participants = CalonPesertaPelatihan::query()
            ->orderBy('id')
            ->get();

        foreach ($participants as $participant) {
            $rows[] = [
                $participant->nama,
                $participant->nik,
                $participant->tempat_lahir,
                $participant->tanggal_lahir?->format('Y-m-d') ?? '',
                $participant->pendidikan_terakhir,
                $participant->nomor_hp,
                $participant->email,
                $participant->alamat,
                $participant->ijazah ?? '',
            ];
        }

        return $this->xlsxService->buildXlsx([
            [
                'name' => 'Calon Peserta',
                'rows' => $rows,
                'widths' => [26, 20, 20, 16, 22, 18, 28, 34, 22],
                'textColumns' => [1, 3, 5, 8],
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
        $seenNiks = [];
        $seenEmails = [];

        foreach ($parsed['rows'] as $index => $rawRow) {
            $excelRowNumber = $index + 2;
            $mapped = $this->xlsxService->extractRowData(
                $rawRow,
                $parsed['headerMap'],
                self::COLUMNS,
                ['nik', 'nomor_hp'],
            );

            if ($this->xlsxService->isRowEmpty($mapped)) {
                continue;
            }

            $mapped['tanggal_lahir'] = $this->xlsxService->normalizeDate($mapped['tanggal_lahir']);

            $validator = Validator::make($mapped, [
                'nama' => ['required', 'string', 'max:255'],
                'nik' => ['required', 'string', 'max:16', Rule::unique('calon_peserta_pelatihan', 'nik')],
                'tempat_lahir' => ['required', 'string', 'max:255'],
                'tanggal_lahir' => ['required', 'date_format:Y-m-d'],
                'pendidikan_terakhir' => ['required', 'string', 'max:255'],
                'nomor_hp' => ['required', 'string', 'max:20'],
                'email' => ['required', 'string', 'email', 'max:255', Rule::unique('calon_peserta_pelatihan', 'email')],
                'alamat' => ['required', 'string', 'max:255'],
                'ijazah' => ['nullable', 'string', 'max:255'],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$excelRowNumber}: {$message}";
                }
            }

            $nik = $mapped['nik'];
            if ($nik !== '') {
                if (isset($seenNiks[$nik])) {
                    $errors[] = "Baris {$excelRowNumber}: NIK {$nik} duplikat dengan baris {$seenNiks[$nik]} di dalam file.";
                } else {
                    $seenNiks[$nik] = $excelRowNumber;
                }
            }

            $email = strtolower($mapped['email']);
            if ($email !== '') {
                if (isset($seenEmails[$email])) {
                    $errors[] = "Baris {$excelRowNumber}: Email {$mapped['email']} duplikat dengan baris {$seenEmails[$email]} di dalam file.";
                } else {
                    $seenEmails[$email] = $excelRowNumber;
                }
            }

            $validatedRows[] = [
                'nama' => $mapped['nama'],
                'nik' => $mapped['nik'],
                'tempat_lahir' => $mapped['tempat_lahir'],
                'tanggal_lahir' => $mapped['tanggal_lahir'],
                'pendidikan_terakhir' => $mapped['pendidikan_terakhir'],
                'nomor_hp' => $mapped['nomor_hp'],
                'email' => $mapped['email'],
                'alamat' => $mapped['alamat'],
                'ijazah' => $mapped['ijazah'] !== '' ? $mapped['ijazah'] : null,
            ];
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
                CalonPesertaPelatihan::create($row);
            }
        });

        return count($validatedRows);
    }
}
