<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Mengambil ID kategori dari parameter route agar pengecekan 'unique' mengabaikan data milik sendiri saat di-update
        $id = $this->route('category');

        return [
            'name' => "required|string|unique:categories,name,{$id}",
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Nama kategori sudah ada.',
        ];
    }
}