<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacilityRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
    public function attributes(): array { return ['name'=>'Nama fasilitas','description'=>'Deskripsi','image'=>'Gambar']; }
    public function messages(): array { return ['required'=>':attribute wajib diisi.','max'=>':attribute maksimal :max karakter.','image'=>':attribute harus berupa gambar.']; }
}
