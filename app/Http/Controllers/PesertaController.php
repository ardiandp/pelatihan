<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportPesertaRequest;
use App\Models\Peserta;
use App\Services\PesertaSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peserta = Peserta::latest()->paginate(10);

        return view('peserta.index', compact('peserta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Show the form for inputting participant data.
     */
    public function inputData()
    {
        return view('peserta.input-data');
    }

    /**
     * Store participant data submitted from the input-data form.
     */
    public function savepeserta(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Identitas peserta
            'nama' => 'required|string|max:150',
            'no_hp_wa' => 'required|string|max:20',
            'nik' => 'required|string|digits:16|unique:peserta,nik',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:150',
            'alamat' => 'nullable|string',

            // Pendidikan
            'pendidikan_terakhir' => 'nullable|string|max:50',
            'no_ijasah' => 'nullable|string|max:100',

            // Dokumen
            'foto_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'scan_siap_kerja' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'scan_ijazah_sma' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',

            // Kesediaan
            'bersedia_ikut_pelatihan' => 'required|boolean',
            'join_group_wa' => 'required|boolean',
        ]);

        // Upload dokumen
        foreach (['foto_ktp', 'scan_siap_kerja', 'scan_ijazah_sma'] as $field) {
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)
                    ->store('dokumen-peserta', 'private');
            }
        }

        // Status default
        $validated['verifikasi'] = 'Pending';

        // Simpan peserta
        Peserta::create($validated);

        return redirect()
            ->back()
            ->with('status', 'Data peserta berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peserta = Peserta::findOrFail($id);

        return view('peserta.show', compact('peserta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peserta = Peserta::findOrFail($id);

        return view('peserta.edit', compact('peserta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peserta = Peserta::findOrFail($id);

        $validated = $request->validate([
            // Identitas
            'nama' => 'required|string|max:150',
            'no_hp_wa' => 'required|string|max:20',
            'nik' => 'required|string|digits:16|unique:peserta,nik,'.$peserta->id,
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:150',
            'alamat' => 'nullable|string',

            // Pendidikan
            'pendidikan_terakhir' => 'nullable|string|max:50',
            'no_ijasah' => 'nullable|string|max:100',

            // Dokumen
            'foto_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'scan_siap_kerja' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'scan_ijazah_sma' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',

            // Kesediaan
            'bersedia_ikut_pelatihan' => 'required|boolean',
            'join_group_wa' => 'required|boolean',

            // Verifikasi
            'verifikasi' => 'required|in:Pending,Diterima,Ditolak',
        ]);

        // Update dokumen jika ada file baru
        foreach (['foto_ktp', 'scan_siap_kerja', 'scan_ijazah_sma'] as $field) {
            if ($request->hasFile($field)) {

                // Hapus dokumen lama
                if ($peserta->$field && Storage::disk('private')->exists($peserta->$field)) {
                    Storage::disk('private')->delete($peserta->$field);
                }

                // Simpan dokumen baru
                $validated[$field] = $request->file($field)
                    ->store('dokumen-peserta', 'private');
            } else {
                unset($validated[$field]);
            }
        }

        $peserta->update($validated);

        return redirect()
            ->route('peserta.index')
            ->with('status', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peserta = Peserta::findOrFail($id);

        // Hapus seluruh dokumen peserta
        foreach (['foto_ktp', 'scan_siap_kerja', 'scan_ijazah_sma'] as $field) {
            if ($peserta->$field && Storage::disk('private')->exists($peserta->$field)) {
                Storage::disk('private')->delete($peserta->$field);
            }
        }

        $peserta->delete();

        return redirect()
            ->route('peserta.index')
            ->with('status', 'Data peserta berhasil dihapus.');
    }

    public function dokumen(Peserta $peserta, string $field)
    {
        // Daftar dokumen yang boleh diakses
        $allowedFields = [
            'foto_ktp',
            'scan_siap_kerja',
            'scan_ijazah_sma',
        ];

        // Validasi nama field
        abort_unless(in_array($field, $allowedFields), 404);

        // Ambil lokasi file dari database
        $path = $peserta->{$field};

        // Pastikan file tersedia
        abort_unless(
            $path && Storage::disk('private')->exists($path),
            404,
            'Dokumen tidak ditemukan.'
        );

        // Tampilkan dokumen
        return Storage::disk('private')->response($path);
    }

    /**
     * Export data peserta ke file Excel.
     */
    public function export(PesertaSpreadsheetService $spreadsheet): Response
    {
        $filename = 'peserta-'.now()->format('Y-m-d_His').'.xlsx';

        return response($spreadsheet->buildExportWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Download template import Excel.
     */
    public function template(PesertaSpreadsheetService $spreadsheet): Response
    {
        $filename = 'template-import-peserta.xlsx';

        return response($spreadsheet->buildTemplateWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Import data peserta dari file Excel/CSV.
     */
    public function import(
        ImportPesertaRequest $request,
        PesertaSpreadsheetService $spreadsheet,
    ): RedirectResponse {
        $importedCount = $spreadsheet->importFromFile($request->file('file'));

        return redirect()->route('peserta.index')
            ->with('status', "{$importedCount} data peserta berhasil diimport.");
    }
}
