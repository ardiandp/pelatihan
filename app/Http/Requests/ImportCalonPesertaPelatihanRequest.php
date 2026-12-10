<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportCalonPesertaPelatihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'extensions:xlsx,csv', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Silakan pilih file Excel (.xlsx) atau CSV (.csv) terlebih dahulu.',
            'file.file' => 'Upload harus berupa file yang valid.',
            'file.extensions' => 'Format file harus .xlsx atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ];
    }
}
