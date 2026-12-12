<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportSpreadsheetRequest;
use App\Models\DataInstruktur;
use App\Services\DataInstrukturSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;



class DataInstrukturController extends Controller
{
    /**
     * Menampilkan daftar instruktur dan PIC.
     */
    public function index(Request $request)
    {
        $query = DataInstruktur::query();

        // Pencarian berdasarkan nama, email, atau NIK
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan peran
        if ($request->filled('peran')) {
            $query->where('peran', $request->peran);
        }

        $dataInstruktur = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('data-instruktur.index', compact('dataInstruktur'));
    }

    /**
     * Menampilkan form tambah data.
     */
    public function create()
    {
        return view('data-instruktur.create');
    }

    /**
     * Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        // Upload dokumen ke private storage
        $validated['upload_ktp'] = $request->file('upload_ktp')
            ? $request->file('upload_ktp')->store('instruktur', 'private')
            : null;

        $validated['upload_npwp'] = $request->file('upload_npwp')
            ? $request->file('upload_npwp')->store('instruktur', 'private')
            : null;

        $validated['upload_buku_tabungan'] = $request->file('upload_buku_tabungan')
            ? $request->file('upload_buku_tabungan')->store('instruktur', 'private')
            : null;

        DataInstruktur::create($validated);

        return redirect()
            ->route('data-instruktur.index')
            ->with('success', 'Data instruktur/PIC berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail data.
     */
    public function show(DataInstruktur $dataInstruktur)
    {
        return view('data-instruktur.show', compact('dataInstruktur'));
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(DataInstruktur $dataInstruktur)
    {
        return view('data-instruktur.edit', compact('dataInstruktur'));
    }

    /**
     * Memperbarui data.
     */
    public function update(Request $request, DataInstruktur $dataInstruktur)
    {
        $validated = $this->validateData($request);

        $documentFields = [
            'upload_ktp',
            'upload_npwp',
            'upload_buku_tabungan',
        ];

        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                // Hapus dokumen lama
                if ($dataInstruktur->$field) {
                    Storage::disk('private')->delete($dataInstruktur->$field);
                }

                // Simpan dokumen baru
                $validated[$field] = $request->file($field)
                    ->store('instruktur', 'private');
            }
        }

        $dataInstruktur->update($validated);

        return redirect()
            ->route('data-instruktur.index')
            ->with('success', 'Data instruktur/PIC berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(DataInstruktur $dataInstruktur)
    {
        $documentFields = [
            'upload_ktp',
            'upload_npwp',
            'upload_buku_tabungan',
        ];

        foreach ($documentFields as $field) {
            if ($dataInstruktur->$field) {
                Storage::disk('private')->delete($dataInstruktur->$field);
            }
        }

        $dataInstruktur->delete();

        return redirect()
            ->route('data-instruktur.index')
            ->with('success', 'Data instruktur/PIC berhasil dihapus.');
    }

    /**
     * Download dokumen.
     */
    public function downloadDocument(
        DataInstruktur $dataInstruktur,
        string $field
    ) {
        $allowedFields = [
            'upload_ktp',
            'upload_npwp',
            'upload_buku_tabungan',
        ];

        abort_unless(in_array($field, $allowedFields, true), 404);

        $path = $dataInstruktur->$field;

        abort_unless(
            $path && Storage::disk('private')->exists($path),
            404
        );

        return Storage::disk('private')->download($path);
    }

    public function import(
        ImportSpreadsheetRequest $request,
        DataInstrukturSpreadsheetService $spreadsheet,
    ): RedirectResponse {
        $importedCount = $spreadsheet->importFromFile($request->file('file'));

        return redirect()
            ->route('data-instruktur.index')
            ->with('status', "{$importedCount} data Instruktur/PIC berhasil diimport.");
    }

    public function export(DataInstrukturSpreadsheetService $spreadsheet): Response
    {
        $filename = 'data-instruktur-'.now()->format('Y-m-d_His').'.xlsx';

        return response($spreadsheet->buildExportWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function template(DataInstrukturSpreadsheetService $spreadsheet): Response
    {
        $filename = 'template-import-data-instruktur.xlsx';

        return response($spreadsheet->buildTemplateWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Validasi input.
     */
    private function validateData(Request $request): array
    {
        return $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'digits:16'],
            'nama_bank' => ['nullable', 'string', 'max:100'],
            'no_rekening' => ['nullable', 'string', 'max:50'],
            'verifikasi' => ['nullable', Rule::in(['Pending', 'Diterima', 'Ditolak'])],

            'tanggal_mulai_pelatihan' => [
                'required',
                'date',
            ],

            'tanggal_selesai_pelatihan' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai_pelatihan',
            ],

            'peran' => [
                'required',
                Rule::in(['Instruktur', 'PIC']),
            ],

            'upload_ktp' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'upload_npwp' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'upload_buku_tabungan' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'tanggal_selesai_pelatihan.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            '*.mimes' => 'Dokumen harus berupa PDF, JPG, JPEG, atau PNG.',
            '*.max' => 'Ukuran dokumen maksimal 5 MB.',
        ]);
    }

    public function lihatDokumen($id, $jenis)
{
    $dataInstruktur = DataInstruktur::findOrFail($id);

    $dokumen = [
        'ktp' => $dataInstruktur->upload_ktp,
        'npwp' => $dataInstruktur->upload_npwp,
        'buku-tabungan' => $dataInstruktur->upload_buku_tabungan,
    ];

    abort_unless(array_key_exists($jenis, $dokumen), 404);

    $path = $dokumen[$jenis];

    abort_if(!$path || !Storage::disk('private')->exists($path), 404);

    return Storage::disk('private')->response($path);
}
}
