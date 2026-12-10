<?php

namespace Tests\Feature;

use App\Models\RekapKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapKegiatanTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_manage_rekap_kegiatan(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('rekap-kegiatan.index'))
            ->assertOk()
            ->assertSeeText('Daftar Rekap Kegiatan')
            ->assertSeeText('Belum ada data rekap kegiatan.');

        $this->get(route('rekap-kegiatan.create'))
            ->assertOk()
            ->assertSeeText('Form Tambah Rekap Kegiatan');

        $this->post(route('rekap-kegiatan.store'), $this->sampleData())
            ->assertRedirect(route('rekap-kegiatan.index'))
            ->assertSessionHas('success');

        $rekap = RekapKegiatan::query()->firstOrFail();

        $this->get(route('rekap-kegiatan.index'))
            ->assertOk()
            ->assertSeeText('Pelatihan Web Programming')
            ->assertSeeText('Budi Santoso');

        $this->get(route('rekap-kegiatan.show', $rekap))
            ->assertOk()
            ->assertSeeText('Pelatihan Web Programming')
            ->assertSeeText('LPK Nusantara');

        $this->get(route('rekap-kegiatan.edit', $rekap))
            ->assertOk()
            ->assertSeeText('Form Edit Rekap Kegiatan');

        $this->put(route('rekap-kegiatan.update', $rekap), $this->sampleData([
            'program_pelatihan' => 'Pelatihan Laravel Lanjutan',
            'status_pengajuan' => 'Disetujui',
        ]))
            ->assertRedirect(route('rekap-kegiatan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('rekap_kegiatan', [
            'id' => $rekap->id,
            'program_pelatihan' => 'Pelatihan Laravel Lanjutan',
            'status_pengajuan' => 'Disetujui',
        ]);

        $this->delete(route('rekap-kegiatan.destroy', $rekap))
            ->assertRedirect(route('rekap-kegiatan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('rekap_kegiatan', ['id' => $rekap->id]);
    }

    public function test_guest_cannot_access_rekap_kegiatan(): void
    {
        $this->get(route('rekap-kegiatan.index'))
            ->assertRedirect(route('login'));
    }

    /**
     * @return array<string, mixed>
     */
    private function sampleData(array $overrides = []): array
    {
        return array_merge([
            'program_pelatihan' => 'Pelatihan Web Programming',
            'pic_bpkk_bbpk' => 'Andi Wijaya',
            'lokasi' => 'Jakarta',
            'asal_organisasi' => 'LPK Nusantara',
            'nama_instruktur' => 'Budi Santoso',
            'jp' => 40,
            'tanggal_mulai_pelatihan' => '2026-12-10',
            'tanggal_selesai_pelatihan' => '2026-12-15',
            'nik' => '3201011205950001',
            'npwp' => '123456789012345',
            'nomor_rekening' => '0011223344',
            'bank' => 'BRI',
            'jumlah_instruktur' => 1,
            'harga_sat' => 150000,
            'jumlah' => 6000000,
            'pph_21' => 300000,
            'jumlah_diterima' => 5700000,
            'status_pengajuan' => 'Draft',
        ], $overrides);
    }
}
