<?php

namespace Tests\Feature;

use App\Models\CalonPesertaPelatihan;
use App\Models\DataInstruktur;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard_page(): void
    {
        $this->get(route('dashboard.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_open_dashboard_with_welcome_message(): void
    {
        $user = User::factory()->create(['name' => 'Admin Pelatihan']);

        $this->actingAs($user)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSeeText('Selamat datang, Admin Pelatihan!')
            ->assertSeeText('Informasi Peserta PIC')
            ->assertSeeText('Jadwal Pelatihan')
            ->assertSee(route('dashboard.index'));
    }

    public function test_dashboard_shows_pic_participants_and_schedule_with_bar_chart(): void
    {
        $user = User::factory()->create(['name' => 'Admin Pelatihan']);
        $this->actingAs($user);

        DataInstruktur::create([
            'email' => 'budi.santoso@example.com',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '1234567890123456',
            'tanggal_mulai_pelatihan' => '2026-12-01',
            'tanggal_selesai_pelatihan' => '2026-12-31',
            'peran' => 'PIC',
        ]);

        DataInstruktur::create([
            'email' => 'siti.aminah@example.com',
            'nama_lengkap' => 'Siti Aminah',
            'nik' => '1234567890123457',
            'tanggal_mulai_pelatihan' => '2026-12-01',
            'tanggal_selesai_pelatihan' => '2026-12-31',
            'peran' => 'Instruktur',
        ]);

        Jadwal::create([
            'kode_kelas' => 'KLS-001',
            'peserta' => 'Nadya Ramadhanti',
            'tanggal' => '2026-12-15',
            'pic' => 'Budi Santoso',
            'instruktur' => 'Siti Aminah',
        ]);

        Jadwal::create([
            'kode_kelas' => 'KLS-002',
            'peserta' => 'Tono Wibowo',
            'tanggal' => '2026-12-15',
            'pic' => 'Budi Santoso',
            'instruktur' => 'Siti Aminah',
        ]);

        Jadwal::create([
            'kode_kelas' => 'KLS-003',
            'peserta' => 'Maya Dewi',
            'tanggal' => '2026-12-20',
            'pic' => 'Budi Santoso',
            'instruktur' => 'Siti Aminah',
        ]);

        CalonPesertaPelatihan::create([
            'nama' => 'Rina Kania',
        ]);

        CalonPesertaPelatihan::create([
            'nama' => 'Bimo Santoso',
        ]);

        $response = $this->get(route('dashboard.index'));

        $response->assertOk()
            ->assertSeeText('Budi Santoso')
            ->assertSeeText('Nadya Ramadhanti')
            ->assertSeeText('Tono Wibowo')
            ->assertSeeText('Maya Dewi')
            ->assertSeeText('Diagram Batang: Jumlah Jadwal per Tanggal')
            ->assertSeeText('Jumlah Peserta')
            ->assertSee('<div class="fs-4 fw-bold">2</div>', false)
            ->assertSeeText('15-12-2026')
            ->assertSeeText('20-12-2026')
            ->assertDontSeeText('siti.aminah@example.com');
    }

    public function test_dashboard_shows_empty_state_when_there_is_no_data(): void
    {
        $user = User::factory()->create(['name' => 'Admin Pelatihan']);
        $this->actingAs($user);

        $this->get(route('dashboard.index'))
            ->assertOk()
            ->assertSeeText('Belum ada data peserta PIC.')
            ->assertSeeText('Belum ada jadwal pelatihan.')
            ->assertSeeText('Jumlah Peserta');
    }

    public function test_dashboard_filters_pic_participants_and_schedule_by_search(): void
    {
        $user = User::factory()->create(['name' => 'Admin Pelatihan']);
        $this->actingAs($user);

        DataInstruktur::create([
            'email' => 'budi.santoso@example.com',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '1234567890123456',
            'tanggal_mulai_pelatihan' => '2026-12-01',
            'tanggal_selesai_pelatihan' => '2026-12-31',
            'peran' => 'PIC',
        ]);

        Jadwal::create([
            'kode_kelas' => 'KLS-001',
            'peserta' => 'Nadya Ramadhanti',
            'tanggal' => '2026-12-15',
        ]);

        $this->get(route('dashboard.index', ['search' => 'Nadya']))
            ->assertOk()
            ->assertSeeText('Nadya Ramadhanti')
            ->assertDontSeeText('Budi Santoso');
    }
}
