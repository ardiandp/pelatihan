<?php

namespace Tests\Feature;

use App\Models\CalonPesertaPelatihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalonPesertaPelatihanTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_manage_calon_peserta_pelatihan(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('calon-peserta-pelatihan.index'))
            ->assertOk()
            ->assertSeeText('Calon Peserta Pelatihan')
            ->assertSeeText('Belum ada data calon peserta pelatihan.')
            ->assertSee(route('calon-peserta-pelatihan.index'));

        $this->get(route('calon-peserta-pelatihan.create'))->assertOk();

        $this->post(route('calon-peserta-pelatihan.store'), $this->participantData())
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status');

        $participant = CalonPesertaPelatihan::query()->where('nik', '367109580296002')->firstOrFail();
        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'id' => $participant->id,
            'nomor_hp' => '089676884772',
        ]);

        $this->get(route('calon-peserta-pelatihan.index'))
            ->assertOk()
            ->assertSeeText('Nadya Ramadhanti')
            ->assertSee(route('calon-peserta-pelatihan.show', $participant));
        $this->get(route('calon-peserta-pelatihan.show', $participant))
            ->assertOk()
            ->assertSeeText('Tangerang')
            ->assertSeeText('SMA');
        $this->get(route('calon-peserta-pelatihan.edit', $participant))->assertOk();

        $updatedData = $this->participantData([
            'nama' => 'Nadya Ramadhanti Updated',
            'tanggal_lahir' => '1996-02-19',
        ]);
        $this->put(route('calon-peserta-pelatihan.update', $participant), $updatedData)
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'id' => $participant->id,
            'nama' => 'Nadya Ramadhanti Updated',
        ]);
        $this->assertSame('1996-02-19', $participant->fresh()->tanggal_lahir->format('Y-m-d'));

        $this->delete(route('calon-peserta-pelatihan.destroy', $participant))
            ->assertRedirect(route('calon-peserta-pelatihan.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('calon_peserta_pelatihan', ['id' => $participant->id]);
    }

    public function test_duplicate_nik_and_email_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $participant = CalonPesertaPelatihan::query()->create($this->participantData());

        $this->from(route('calon-peserta-pelatihan.create'))
            ->post(route('calon-peserta-pelatihan.store'), $this->participantData([
                'nama' => 'Peserta Lain',
            ]))
            ->assertRedirect(route('calon-peserta-pelatihan.create'))
            ->assertSessionHasErrors(['nik', 'email']);

        $this->put(route('calon-peserta-pelatihan.update', $participant), $this->participantData([
            'email' => 'peserta-lain@example.com',
            'nik' => '367109580296003',
        ]))->assertRedirect(route('calon-peserta-pelatihan.index'));

        $this->assertDatabaseHas('calon_peserta_pelatihan', [
            'id' => $participant->id,
            'nik' => '367109580296003',
            'email' => 'peserta-lain@example.com',
        ]);
    }

    public function test_guest_cannot_access_calon_peserta_pelatihan(): void
    {
        $this->get(route('calon-peserta-pelatihan.index'))
            ->assertRedirect(route('login'));
    }

    /**
     * @return array<string, string>
     */
    private function participantData(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Nadya Ramadhanti',
            'nik' => '367109580296002',
            'tempat_lahir' => 'Tangerang',
            'tanggal_lahir' => '1996-02-18',
            'pendidikan_terakhir' => 'SMA',
            'nomor_hp' => '089676884772',
            'email' => 'nramadhanti218@gmail.com',
            'alamat' => 'Tangerang',
            'ijazah' => '',
        ], $overrides);
    }
}
