<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCalonPesertaPelatihanRequest;
use App\Http\Requests\UpdateCalonPesertaPelatihanRequest;
use App\Models\CalonPesertaPelatihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CalonPesertaPelatihanController extends Controller
{
    public function index(): View
    {
        $calonPesertaPelatihans = CalonPesertaPelatihan::query()
            ->latest()
            ->paginate(10);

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
}
