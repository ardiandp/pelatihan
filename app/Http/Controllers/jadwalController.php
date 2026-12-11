<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportSpreadsheetRequest;
use App\Models\Jadwal;
use App\Services\JadwalSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Jadwal::query();

        // Pencarian berdasarkan kode kelas, kode voucher, asal organisasi, peserta, PIC, atau instruktur
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_kelas', 'like', "%{$search}%")
                    ->orWhere('kode_voucher', 'like', "%{$search}%")
                    ->orWhere('asal_organisasi', 'like', "%{$search}%")
                    ->orWhere('peserta', 'like', "%{$search}%")
                    ->orWhere('pic', 'like', "%{$search}%")
                    ->orWhere('instruktur', 'like', "%{$search}%");
            });
        }

        $jadwal = $query
            ->orderBy('tanggal', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('jadwal.index', compact('jadwal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jadwal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kelas' => 'required|string|max:255',
            'kode_voucher' => 'nullable|string|max:255',
            'nomor_rekening_siswa' => 'nullable|string|max:50',
            'bank_siswa' => 'nullable|string|max:100',
            'asal_organisasi' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'peserta' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'pic' => 'nullable|string|max:255',
            'rekening_pic' => 'nullable|string|max:50',
            'bank_pic' => 'nullable|string|max:100',
            'no_telpon_pic' => 'nullable|string|max:20',
            'instruktur' => 'nullable|string|max:255',
            'rekening_instruktur' => 'nullable|string|max:50',
            'bank_instruktur' => 'nullable|string|max:100',
            'no_telpon_instruktur' => 'nullable|string|max:20',
        ]);

        Jadwal::create($validated);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal pelatihan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jadwal = Jadwal::find($id);

        return view('jadwal.show', compact('jadwal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'kode_kelas' => 'required|string|max:255',
            'kode_voucher' => 'nullable|string|max:255',
            'nomor_rekening_siswa' => 'nullable|string|max:50',
            'bank_siswa' => 'nullable|string|max:100',
            'asal_organisasi' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'peserta' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'pic' => 'nullable|string|max:255',
            'rekening_pic' => 'nullable|string|max:50',
            'bank_pic' => 'nullable|string|max:100',
            'no_telpon_pic' => 'nullable|string|max:20',
            'instruktur' => 'nullable|string|max:255',
            'rekening_instruktur' => 'nullable|string|max:50',
            'bank_instruktur' => 'nullable|string|max:100',
            'no_telpon_instruktur' => 'nullable|string|max:20',
        ]);

        $jadwal->update($validated);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal pelatihan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jadwal = Jadwal::find($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal deleted successfully');
    }

    public function export(JadwalSpreadsheetService $spreadsheet): Response
    {
        $filename = 'jadwal-pelatihan-'.now()->format('Y-m-d_His').'.xlsx';

        return response($spreadsheet->buildExportWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function template(JadwalSpreadsheetService $spreadsheet): Response
    {
        $filename = 'template-import-jadwal.xlsx';

        return response($spreadsheet->buildTemplateWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function import(
        ImportSpreadsheetRequest $request,
        JadwalSpreadsheetService $spreadsheet,
    ): RedirectResponse {
        $importedCount = $spreadsheet->importFromFile($request->file('file'));

        return redirect()->route('jadwal.index')
            ->with('status', "{$importedCount} data jadwal pelatihan berhasil diimport.");
    }
}
