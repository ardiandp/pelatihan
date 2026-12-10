<?php

namespace App\Http\Controllers;

use App\Models\RekapKegiatan;
use Illuminate\Http\Request;

class RekapKegiatanController extends Controller
{
    /**
     * Menampilkan daftar rekap kegiatan.
     */
    public function index(Request $request)
    {
        $query = RekapKegiatan::query();

        // Pencarian data
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('program_pelatihan', 'like', "%{$search}%")
                    ->orWhere('pic_bpkk_bbpk', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('asal_organisasi', 'like', "%{$search}%")
                    ->orWhere('nama_instruktur', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // Filter status pengajuan
        if ($request->filled('status_pengajuan')) {
            $query->where(
                'status_pengajuan',
                $request->status_pengajuan
            );
        }

        // Filter periode berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_mulai_pelatihan',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal_selesai_pelatihan',
                '<=',
                $request->tanggal_selesai
            );
        }

        $rekapKegiatan = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'rekapkegiatan.index',
            compact('rekapKegiatan')
        );
    }

    /**
     * Menampilkan form tambah.
     */
    public function create()
    {
        return view('rekapkegiatan.create');
    }

    /**
     * Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        if (empty($validated['status_pengajuan'])) {
            $validated['status_pengajuan'] = 'Draft';
        }

        RekapKegiatan::create($validated);

        return redirect()
            ->route('rekap-kegiatan.index')
            ->with('success', 'Rekap kegiatan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail.
     */
    public function show(RekapKegiatan $rekapKegiatan)
    {
        return view(
            'rekapkegiatan.show',
            compact('rekapKegiatan')
        );
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(RekapKegiatan $rekapKegiatan)
    {
        return view(
            'rekapkegiatan.edit',
            compact('rekapKegiatan')
        );
    }

    /**
     * Memperbarui data.
     */
    public function update(
        Request $request,
        RekapKegiatan $rekapKegiatan
    ) {
        $validated = $this->validateData($request);

        if (empty($validated['status_pengajuan'])) {
            $validated['status_pengajuan'] = 'Draft';
        }

        $rekapKegiatan->update($validated);

        return redirect()
            ->route('rekap-kegiatan.index')
            ->with('success', 'Rekap kegiatan berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(RekapKegiatan $rekapKegiatan)
    {
        $rekapKegiatan->delete();

        return redirect()
            ->route('rekap-kegiatan.index')
            ->with('success', 'Rekap kegiatan berhasil dihapus.');
    }

    /**
     * Validasi input rekap kegiatan.
     */
    private function validateData(Request $request): array
    {
        return $request->validate([
            'program_pelatihan' => [
                'required',
                'string',
                'max:255',
            ],

            'pic_bpkk_bbpk' => [
                'required',
                'string',
                'max:255',
            ],

            'lokasi' => [
                'required',
                'string',
                'max:255',
            ],

            'asal_organisasi' => [
                'required',
                'string',
                'max:255',
            ],

            'nama_instruktur' => [
                'required',
                'string',
                'max:255',
            ],

            'jp' => [
                'required',
                'integer',
                'min:0',
            ],

            'tanggal_mulai_pelatihan' => [
                'required',
                'date',
            ],

            'tanggal_selesai_pelatihan' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai_pelatihan',
            ],

            'nik' => [
                'required',
                'digits:16',
            ],

            'npwp' => [
                'nullable',
                'string',
                'max:30',
            ],

            'nomor_rekening' => [
                'nullable',
                'string',
                'max:50',
            ],

            'bank' => [
                'nullable',
                'string',
                'max:100',
            ],

            'jumlah_instruktur' => [
                'required',
                'integer',
                'min:1',
            ],

            'harga_sat' => [
                'required',
                'numeric',
                'min:0',
            ],

            'jumlah' => [
                'required',
                'numeric',
                'min:0',
            ],

            'pph_21' => [
                'required',
                'numeric',
                'min:0',
            ],

            'jumlah_diterima' => [
                'required',
                'numeric',
                'min:0',
            ],

            'status_pengajuan' => [
                'nullable',
                'string',
                'max:50',
            ],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'tanggal_selesai_pelatihan.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);
    }
}
