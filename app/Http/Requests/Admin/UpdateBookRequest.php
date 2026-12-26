<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    protected function prepareForValidation(): void { $this->merge(['is_published' => $this->boolean('is_published')]); }
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'digits:4'],
            'isbn' => ['nullable', 'string', 'max:50'],
            'category' => ['nullable', 'string', 'max:100'],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'call_number' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:150'],
            'synopsis' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'max:2048'],
            'stock' => ['required', 'integer', 'min:0'],
            'total' => ['required', 'integer', 'min:0'],
            'is_published' => ['boolean'],
        ];
    }
    public function attributes(): array
    {
        return ['title'=>'Judul','slug'=>'Slug','author'=>'Penulis','publisher'=>'Penerbit','year'=>'Tahun','isbn'=>'ISBN','category'=>'Kategori','program_studi'=>'Program studi','call_number'=>'Nomor panggil','location'=>'Lokasi','synopsis'=>'Sinopsis','cover'=>'Sampul','stock'=>'Stok tersedia','total'=>'Total eksemplar','is_published'=>'Status terbit'];
    }
    public function messages(): array
    {
        return ['required'=>':attribute wajib diisi.','max'=>':attribute maksimal :max karakter.','digits'=>':attribute harus :digits digit.','integer'=>':attribute harus berupa angka.','min'=>':attribute minimal :min.','image'=>':attribute harus berupa gambar.'];
    }
}
