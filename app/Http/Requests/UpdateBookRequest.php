<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $bookId = $this->route('book') ?? $this->route('id');

        return [
            'judul' => ['sometimes','required','string','max:255'],
            'pengarang' => ['sometimes','required','string','max:255'],
            'penerbit' => ['nullable','string','max:255'],
            'tahun_terbit' => ['nullable','digits:4','integer'],
            'jumlah_halaman' => ['nullable','integer','min:1'],
            'kategori' => ['nullable','string','max:100'],
            'isbn' => ['sometimes','required','string','max:50', Rule::unique('books','isbn')->ignore($bookId)],
            'status' => ['nullable', Rule::in(['Tersedia','Dipinjam'])],
            'borrowed_by' => ['sometimes','nullable','string','max:255'],
        ];
    }
}
