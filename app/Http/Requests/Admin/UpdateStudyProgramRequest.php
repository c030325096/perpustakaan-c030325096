<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudyProgramRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'book_count' => ['nullable', 'integer', 'min:0'],
        ];
    }
    public function attributes(): array { return ['name'=>'Nama program studi','slug'=>'Slug','description'=>'Deskripsi','icon'=>'Ikon','book_count'=>'Jumlah buku']; }
    public function messages(): array { return ['required'=>':attribute wajib diisi.','max'=>':attribute maksimal :max karakter.','integer'=>':attribute harus berupa angka.','min'=>':attribute minimal :min.']; }
}
