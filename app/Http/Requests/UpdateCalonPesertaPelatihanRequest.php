<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCalonPesertaPelatihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $calonPesertaPelatihan = $this->route('calon_peserta_pelatihan');

        return [
            'nama' => ['required', 'string', 'max:255'],
            'nik' => [
                'required',
                'string',
                'max:16',
                Rule::unique('calon_peserta_pelatihan', 'nik')->ignore($calonPesertaPelatihan),
            ],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'pendidikan_terakhir' => ['required', 'string', 'max:255'],
            'nomor_hp' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('calon_peserta_pelatihan', 'email')->ignore($calonPesertaPelatihan),
            ],
            'alamat' => ['required', 'string', 'max:255'],
            'ijazah' => ['nullable', 'string', 'max:255'],
        ];
    }
}
