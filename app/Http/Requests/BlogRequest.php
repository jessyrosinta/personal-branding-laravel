<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Aturan validasi form tambah dan ubah artikel blog. */
class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string', 'min:100'],
            'published_at' => ['required', 'date'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'title' => 'judul',
            'content' => 'isi artikel',
            'published_at' => 'tanggal terbit',
            'cover_image' => 'gambar sampul',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'min.string' => ':Attribute minimal :min karakter.',
            'date' => 'Tanggal tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'cover_image.image' => 'Berkas harus berupa gambar.',
            'cover_image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran gambar maksimal 5 MB.',
            'cover_image.uploaded' => 'Gambar gagal diunggah. Ukurannya mungkin melebihi batas server (upload_max_filesize di php.ini).',
        ];
    }
}
