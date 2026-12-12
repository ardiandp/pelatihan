<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;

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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:16|unique:peserta,nik',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'pendidikan_terakhir' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:15',
            'email' => 'required|email|max:255|unique:peserta,email',
            'alamat' => 'required|string|max:500',
            'ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'verifikasi' => 'nullable|in:Pending,Diterima,Ditolak',
        ]);

        // Handle file upload for ijazah
        if ($request->hasFile('ijazah')) {
            $file = $request->file('ijazah');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/ijazah', $filename);
            $validatedData['ijazah'] = $path;
        }

        Peserta::create($validatedData);

        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil ditambahkan.');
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

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:16|unique:peserta,nik,' . $peserta->id,
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'pendidikan_terakhir' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:15',
            'email' => 'required|email|max:255|unique:peserta,email,' . $peserta->id,
            'alamat' => 'required|string|max:500',
            'ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'verifikasi' => 'nullable|in:Pending,Diterima,Ditolak',
        ]);

        // Handle file upload for ijazah
        if ($request->hasFile('ijazah')) {
            // Delete old file if exists
            if ($peserta->ijazah) {
                Storage::delete($peserta->ijazah);
            }

            $file = $request->file('ijazah');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/ijazah', $filename);
            $validatedData['ijazah'] = $path;
        }

        $peserta->update($validatedData);

        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peserta = Peserta::findOrFail($id);

        // Delete file if exists
        if ($peserta->ijazah) {
            Storage::delete($peserta->ijazah);
        }

        $peserta->delete();

        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil dihapus.');
    }
}
