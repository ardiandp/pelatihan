<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportCalonPesertaPelatihanRequest;
use App\Http\Requests\StoreCalonPesertaPelatihanRequest;
use App\Http\Requests\UpdateCalonPesertaPelatihanRequest;
use App\Models\CalonPesertaPelatihan;
use App\Services\CalonPesertaPelatihanSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CalonPesertaPelatihanController extends Controller
{
    public function index(Request $request): View
    {
        $query = CalonPesertaPelatihan::query();

        // Pencarian berdasarkan nama, NIK, atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $calonPesertaPelatihans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('calon_peserta_pelatihan.index', compact('calonPesertaPelatihans'));
    }

    public function create(): View
    {
        return view('calon_peserta_pelatihan.create', [
            'calonPesertaPelatihan' => new CalonPesertaPelatihan,
        ]);
    }

    public function store(StoreCalonPesertaPelatihanRequest $request): RedirectResponse
    {
        CalonPesertaPelatihan::create($request->validated());

        return redirect()->route('calon-peserta-pelatihan.index')
            ->with('status', 'Calon peserta pelatihan berhasil ditambahkan.');
    }

    public function show(CalonPesertaPelatihan $calonPesertaPelatihan): View
    {
        return view('calon_peserta_pelatihan.show', compact('calonPesertaPelatihan'));
    }

    public function edit(CalonPesertaPelatihan $calonPesertaPelatihan): View
    {
        return view('calon_peserta_pelatihan.edit', compact('calonPesertaPelatihan'));
    }

    public function update(
        UpdateCalonPesertaPelatihanRequest $request,
        CalonPesertaPelatihan $calonPesertaPelatihan,
    ): RedirectResponse {
        $calonPesertaPelatihan->update($request->validated());

        return redirect()->route('calon-peserta-pelatihan.index')
            ->with('status', 'Data calon peserta pelatihan berhasil diperbarui.');
    }

    public function destroy(CalonPesertaPelatihan $calonPesertaPelatihan): RedirectResponse
    {
        $calonPesertaPelatihan->delete();

        return redirect()->route('calon-peserta-pelatihan.index')
            ->with('status', 'Calon peserta pelatihan berhasil dihapus.');
    }

    public function export(CalonPesertaPelatihanSpreadsheetService $spreadsheet): Response
    {
        $filename = 'calon-peserta-pelatihan-'.now()->format('Y-m-d_His').'.xlsx';

        return response($spreadsheet->buildExportWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function template(CalonPesertaPelatihanSpreadsheetService $spreadsheet): Response
    {
        $filename = 'template-import-calon-peserta-pelatihan.xlsx';

        return response($spreadsheet->buildTemplateWorkbook(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function import(
        ImportCalonPesertaPelatihanRequest $request,
        CalonPesertaPelatihanSpreadsheetService $spreadsheet,
    ): RedirectResponse {
        $importedCount = $spreadsheet->importFromFile($request->file('file'));

        return redirect()->route('calon-peserta-pelatihan.index')
            ->with('status', "{$importedCount} data calon peserta pelatihan berhasil diimport.");
    }
}
