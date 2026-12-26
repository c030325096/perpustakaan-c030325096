<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    protected function prepareForValidation(): void
    {
        $this->merge(['is_published' => $this->boolean('is_published'), 'is_important' => $this->boolean('is_important')]);
    }
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:50'],
            'is_important' => ['boolean'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
    public function attributes(): array
    {
        return ['title'=>'Judul','slug'=>'Slug','excerpt'=>'Ringkasan','body'=>'Isi pengumuman','category'=>'Kategori','is_important'=>'Penting','is_published'=>'Status terbit','published_at'=>'Tanggal terbit'];
    }
    public function messages(): array
    {
        return ['required'=>':attribute wajib diisi.','max'=>':attribute maksimal :max karakter.','date'=>':attribute tidak valid.'];
    }
}
