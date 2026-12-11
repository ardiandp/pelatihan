<?php

namespace App\Http\Controllers;

use App\Models\CalonPesertaPelatihan;
use App\Models\DataInstruktur;
use App\Models\Jadwal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with PIC information and the training schedule.
     */
    public function index(Request $request): View
    {
        $picQuery = DataInstruktur::where('peran', 'PIC');

        // Pencarian berdasarkan nama, email, atau NIK
        if ($request->filled('search')) {
            $search = $request->search;

            $picQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $picParticipants = $picQuery
            ->orderBy('nama_lengkap')
            ->get();

        $totalPic = $picParticipants->count();

        $totalInstruktur = DataInstruktur::where('peran', 'Instruktur')->count();

        $jadwalQuery = Jadwal::query();

        // Pencarian berdasarkan kode kelas, kode voucher, asal organisasi, peserta, PIC, atau instruktur
        if ($request->filled('search')) {
            $search = $request->search;

            $jadwalQuery->where(function ($q) use ($search) {
                $q->where('kode_kelas', 'like', "%{$search}%")
                    ->orWhere('kode_voucher', 'like', "%{$search}%")
                    ->orWhere('asal_organisasi', 'like', "%{$search}%")
                    ->orWhere('peserta', 'like', "%{$search}%")
                    ->orWhere('pic', 'like', "%{$search}%")
                    ->orWhere('instruktur', 'like', "%{$search}%");
            });
        }

        $jadwal = $jadwalQuery
            ->orderBy('tanggal')
            ->get();

        $totalJadwal = $jadwal->count();

        $barChart = $this->buildBarChart($jadwal);

        $totalPeserta = CalonPesertaPelatihan::count();

        return view('dashboard.index', compact(
            'picParticipants',
            'totalPeserta',
            'totalPic',
            'totalInstruktur',
            'totalJadwal',
            'jadwal',
            'barChart'
        ));
    }

    /**
     * Build the bar chart data: jumlah jadwal per tanggal.
     *
     * @param  Collection<int, Jadwal>  $jadwal
     * @return array<int, array{label: string, value: int, percent: int}>
     */
    private function buildBarChart(Collection $jadwal): array
    {
        $counts = [];

        foreach ($jadwal as $item) {
            $label = $item->tanggal->format('d-m-Y');
            $counts[$label] = ($counts[$label] ?? 0) + 1;
        }

        $max = $counts === [] ? 0 : max($counts);

        $barChart = [];

        foreach ($counts as $label => $count) {
            $barChart[] = [
                'label' => $label,
                'value' => $count,
                'percent' => $max > 0 ? (int) round(100 * $count / $max) : 0,
            ];
        }

        return $barChart;
    }
}
