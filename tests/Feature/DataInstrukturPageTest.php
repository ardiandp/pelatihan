<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataInstrukturPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_data_instruktur_page_with_admin_layout(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('data-instruktur.index'))
            ->assertOk()
            ->assertSeeText('Daftar Instruktur dan PIC')
            ->assertSeeText('Belum ada data instruktur/PIC.')
            ->assertSeeText('Template Import')
            ->assertSeeText('Import Data')
            ->assertSeeText('Export Data')
            ->assertSeeText('Kelola Pengguna')
            ->assertSee(route('data-instruktur.index'));
    }

    public function test_guest_is_redirected_to_login_from_data_instruktur_page(): void
    {
        $this->get(route('data-instruktur.index'))
            ->assertRedirect(route('login'));
    }
}
