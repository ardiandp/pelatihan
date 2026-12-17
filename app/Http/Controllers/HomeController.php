<?php

namespace App\Http\Controllers;

use App\Models\CalonPesertaPelatihan;
use App\Models\DataInstruktur;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        return view('home');
    }

    public function daftarPesertaPelatihan()
    {
        return view('peserta.input-data');
    }

    public function storePeserta(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:16',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'pendidikan_terakhir' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string|max:255',
            'ijazah' => 'nullable|string|max:255',
        ]);

        CalonPesertaPelatihan::create($validatedData);

        return redirect()->route('daftar-peserta-pelatihan')->with('success', 'Data peserta pelatihan berhasil disimpan.');
    }

    public function storeInstruktur(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'nullable|email|max:150',
            'nama_lengkap' => 'required|string|max:150',
            'nik' => 'required|digits:16',

            'nama_bank' => 'nullable|string|max:100',
            'no_rekening' => 'nullable|string|max:50',

            'tanggal_mulai_pelatihan' => 'required|date',
            'tanggal_selesai_pelatihan' => 'required|date|after_or_equal:tanggal_mulai_pelatihan',

            'peran' => 'required|in:Instruktur,PIC',

            // Validasi dokumen maksimal 5 MB
            'upload_ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'upload_npwp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'upload_buku_tabungan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Simpan dokumen ke private storage
        $documentFields = [
            'upload_ktp',
            'upload_npwp',
            'upload_buku_tabungan',
        ];

        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                $validatedData[$field] = $request->file($field)
                    ->store('instruktur', 'private');
            }
        }

        // Status verifikasi ditentukan oleh sistem
        $validatedData['verifikasi'] = 'Pending';

        // Simpan data
        DataInstruktur::create($validatedData);

        return redirect()
            ->route('home')
            ->with('success', 'Pendaftaran instruktur berhasil dikirim dan menunggu verifikasi admin.');
    }

    public function daftarInstruktur()
    {
        return view('home.daftar-instruktur');
    }
}
