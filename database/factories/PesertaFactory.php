<?php

namespace Database\Factories;

use App\Models\Peserta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Peserta>
 */
class PesertaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tanggalLahir = $this->faker->dateTimeBetween(
            '-50 years',
            '-18 years'
        );

        return [
            'nama' => $this->faker->name(),

            'nik' => $this->faker->unique()->numerify('################'),

            'tempat_lahir' => $this->faker->city(),

            // Disimpan sebagai string dengan format dd/mm/yyyy
            'tanggal_lahir' => $tanggalLahir->format('d/m/Y'),

            'pendidikan_terakhir' => $this->faker->randomElement([
                'SMA',
                'SMK',
                'D1',
                'D2',
                'D3',
                'D4',
                'S1',
                'S2',
            ]),

            'nomor_hp' => '08' . $this->faker->numerify('############'),

            'email' => $this->faker->unique()->safeEmail(),

            'alamat' => $this->faker->address(),

            // Tidak membuat link dokumen palsu
            'ijazah' => null,

            'verifikasi' => $this->faker->randomElement([
                'Pending',
                'Diterima',
                'Ditolak',
            ]),
        ];
    }
}
