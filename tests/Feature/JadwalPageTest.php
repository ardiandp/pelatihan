<?php

namespace Tests\Feature;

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
            ->assertSeeText('Belum ada jadwal.')
            ->assertSeeText('Kelola Pengguna')
            ->assertSee(route('jadwal.index'));
    }

    public function test_guest_is_redirected_to_login_from_jadwal_page(): void
    {
        $this->get(route('jadwal.index'))
            ->assertRedirect(route('login'));
    }
}
