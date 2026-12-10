<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_and_search_users(): void
    {
        $admin = User::factory()->create();
        $match = User::factory()->create(['name' => 'Dewi Anggraini', 'email' => 'dewi@example.com']);
        User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);

        $this->actingAs($admin)
            ->get(route('users.index', ['search' => 'dewi']))
            ->assertOk()
            ->assertSee('data-bs-theme-value="dark"', false)
            ->assertSeeText('Gelap')
            ->assertSeeText($match->name)
            ->assertDontSeeText('Budi Santoso');
    }

    public function test_authenticated_user_can_create_edit_and_delete_another_user(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->get(route('users.create'))->assertOk();
        $this->post(route('users.store'), [
            'name' => 'Dewi Anggraini',
            'email' => 'dewi@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('users.index'));

        $user = User::query()->where('email', 'dewi@example.com')->firstOrFail();
        $this->assertTrue(password_verify('secret123', $user->password));

        $this->get(route('users.edit', $user))->assertOk();
        $this->put(route('users.update', $user), [
            'name' => 'Dewi Updated',
            'email' => 'dewi@example.com',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Dewi Updated']);
        $this->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_user_cannot_delete_their_own_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }
}
