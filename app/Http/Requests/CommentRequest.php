<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Aturan validasi komentar pengunjung pada artikel. */
class CommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Jika validasi gagal, kembali ke bagian komentar pada artikel yang sama. */
    protected function getRedirectUrl(): string
    {
        return route('blog.show', $this->route('blog')).'#komentar';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:120'],
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'email' => 'email', 'body' => 'komentar'];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'min.string' => ':Attribute minimal :min karakter.',
            'email' => 'Format email tidak valid.',
        ];
    }
}
