<?php

namespace App\Http\Requests;

use App\Models\Portfolio;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Aturan validasi form tambah dan ubah portofolio. */
class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'type' => ['required', Rule::in(array_keys(Portfolio::TYPES))],
            'status' => ['required', Rule::in(Portfolio::STATUSES)],
            'role' => ['nullable', 'string', 'max:100'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'project_date' => ['required', 'date'],
            'technologies' => ['required_without:new_technologies', 'array'],
            'technologies.*' => ['integer', 'exists:technologies,id'],
            'new_technologies' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'subtitle' => 'subjudul',
            'description' => 'deskripsi',
            'type' => 'jenis',
            'status' => 'status',
            'role' => 'peran',
            'project_url' => 'alamat situs',
            'project_date' => 'tanggal',
            'technologies' => 'teknologi',
            'new_technologies' => 'teknologi baru',
            'image' => 'gambar',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'min.string' => ':Attribute minimal :min karakter.',
            'url' => 'Alamat situs harus diawali http:// atau https://.',
            'date' => 'Tanggal tidak valid.',
            'in' => 'Pilihan :attribute tidak valid.',
            'technologies.required_without' => 'Pilih minimal satu teknologi, atau tulis teknologi baru.',
            'technologies.*.exists' => 'Teknologi yang dipilih tidak ditemukan.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gambar gagal diunggah. Ukurannya mungkin melebihi batas server (upload_max_filesize di php.ini).',
        ];
    }
}
