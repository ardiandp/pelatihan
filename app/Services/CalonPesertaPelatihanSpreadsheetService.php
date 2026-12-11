<?php

namespace App\Services;

use App\Models\CalonPesertaPelatihan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CalonPesertaPelatihanSpreadsheetService
{
    /**
     * Daftar kolom yang digunakan dalam import dan export.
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
     * Hanya nama yang wajib tersedia pada header Excel.
     */
    private const REQUIRED_COLUMNS = [
        'nama',
    ];

    /**
     * Alternatif nama header Excel.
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
        private readonly SimpleXlsxService $xlsxService
    ) {}

    /**
     * Membuat file template Excel.
     */
    public function buildTemplateWorkbook(): string
    {
        $guideRows = [
            ['Kolom', 'Status', 'Format / Keterangan', 'Contoh'],
            ['nama', 'Wajib', 'Teks', 'Nadya Ramadhanti'],
            ['nik', 'Opsional', 'Teks, disimpan apa adanya', '367109580296002'],
            ['tempat_lahir', 'Opsional', 'Teks, disimpan apa adanya', 'Tangerang'],
            ['tanggal_lahir', 'Opsional', 'Teks, disimpan apa adanya', '18/02/1996'],
            ['pendidikan_terakhir', 'Opsional', 'Teks, disimpan apa adanya', 'SMA'],
            ['nomor_hp', 'Opsional', 'Teks, disimpan apa adanya', '089676884772'],
            ['email', 'Opsional', 'Teks, disimpan apa adanya', 'email apa adanya'],
            ['alamat', 'Opsional', 'Teks, disimpan apa adanya', 'Jl. Merdeka No. 10, Tangerang'],
            ['ijazah', 'Opsional', 'Teks, disimpan apa adanya', 'IJZ-2014-001'],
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

    /**
     * Membuat file export Excel.
     */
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
                $participant->tanggal_lahir ?? '',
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
     * Import data calon peserta dari Excel.
     *
     * Ketentuan:
     * - Nama wajib diisi.
     * - Kolom lainnya opsional.
     * - Semua nilai disimpan sebagai string.
     * - Tidak melakukan validasi format data.
     * - Tidak melakukan pengecekan duplikasi.
     * - Nilai tanggal tidak dinormalisasi.
     */
    public function importFromFile(UploadedFile $file): int
    {
        $parsed = $this->xlsxService->readUploadedRows(
            $file,
            self::COLUMNS,
            self::REQUIRED_COLUMNS,
            self::HEADER_ALIASES,
        );

        $importRows = [];

        foreach ($parsed['rows'] as $rawRow) {
            $row = [];

            foreach (self::COLUMNS as $column) {
                $columnIndex = $parsed['headerMap'][$column] ?? null;
                $row[$column] = (string) ($columnIndex !== null ? ($rawRow[$columnIndex] ?? '') : '');
            }

            if (trim($row['nama']) === '') {
                continue;
            }

            $importRows[] = [
                'nama' => $row['nama'],
                'nik' => $row['nik'],
                'tempat_lahir' => $row['tempat_lahir'],
                'tanggal_lahir' => $row['tanggal_lahir'],
                'pendidikan_terakhir' => $row['pendidikan_terakhir'],
                'nomor_hp' => $row['nomor_hp'],
                'email' => $row['email'],
                'alamat' => $row['alamat'],
                'ijazah' => $row['ijazah'],
            ];
        }

        // Pastikan terdapat minimal satu baris dengan nama.
        if (empty($importRows)) {
            throw ValidationException::withMessages([
                'file' => [
                    'Tidak ditemukan data peserta yang memiliki nama.',
                ],
            ]);
        }

        // Simpan seluruh data dalam satu transaksi.
        DB::transaction(function () use ($importRows): void {
            foreach ($importRows as $row) {
                CalonPesertaPelatihan::create($row);
            }
        });

        return count($importRows);
    }
}
