<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_jadwal_page_with_admin_layout(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('jadwal.index'))
            ->assertOk()
            ->assertSeeText('Jadwal Pelatihan')
            ->assertSeeText('Belum ada data jadwal pelatihan.')
            ->assertSeeText('Kelola Pengguna')
            ->assertSee(route('jadwal.index'));
    }

    public function test_guest_is_redirected_to_login_from_jadwal_page(): void
    {
        $this->get(route('jadwal.index'))
            ->assertRedirect(route('login'));
    }

    public function test_jadwal_page_filters_rows_by_search(): void
    {
        $this->actingAs(User::factory()->create());

        Jadwal::create([
            'kode_kelas' => 'KLS-001',
            'peserta' => 'Nadya Ramadhanti',
            'tanggal' => '2026-12-15',
        ]);

        Jadwal::create([
            'kode_kelas' => 'KLS-002',
            'peserta' => 'Tono Wibowo',
            'tanggal' => '2026-12-16',
        ]);

        $this->get(route('jadwal.index', ['search' => 'Nadya']))
            ->assertOk()
            ->assertSeeText('Nadya Ramadhanti')
            ->assertDontSeeText('Tono Wibowo');
    }
}
