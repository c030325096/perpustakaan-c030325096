<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLibraryProfileRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array
    {
        return [
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],
            'greeting_name' => ['nullable', 'string', 'max:255'],
            'greeting_title' => ['nullable', 'string', 'max:255'],
            'greeting_body' => ['nullable', 'string'],
            'greeting_photo' => ['nullable', 'image', 'max:2048'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'service_hours_weekdays' => ['nullable', 'string', 'max:100'],
            'service_hours_saturday' => ['nullable', 'string', 'max:100'],
            'service_hours_sunday' => ['nullable', 'string', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'youtube' => ['nullable', 'string', 'max:255'],
        ];
    }
    public function attributes(): array
    {
        return [
            'hero_title'=>'Judul hero','hero_description'=>'Deskripsi hero','greeting_name'=>'Nama sambutan','greeting_title'=>'Jabatan sambutan','greeting_body'=>'Isi sambutan','greeting_photo'=>'Foto sambutan','vision'=>'Visi','mission'=>'Misi','address'=>'Alamat','phone'=>'Telepon','email'=>'Email','service_hours_weekdays'=>'Jam layanan (hari kerja)','service_hours_saturday'=>'Jam layanan (Sabtu)','service_hours_sunday'=>'Jam layanan (Minggu)','instagram'=>'Instagram','youtube'=>'YouTube'
        ];
    }
    public function messages(): array { return ['required'=>':attribute wajib diisi.','max'=>':attribute maksimal :max karakter.','email'=>'Format :attribute tidak valid.','image'=>':attribute harus berupa gambar.']; }
}
