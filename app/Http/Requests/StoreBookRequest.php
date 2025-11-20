<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required','string','max:255'],
            'pengarang' => ['required','string','max:255'],
            'penerbit' => ['nullable','string','max:255'],
            'tahun_terbit' => ['nullable','digits:4','integer'],
            'jumlah_halaman' => ['nullable','integer','min:1'],
            'kategori' => ['nullable','string','max:100'],
            'isbn' => ['required','string','max:50','unique:books,isbn'],
            'status' => ['nullable', Rule::in(['Tersedia','Dipinjam'])],
        ];
    }
}
