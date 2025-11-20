<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class BookResource extends JsonResource
{
    public function toArray($request): array
    {
        $tz = config('app.timezone') ?: 'UTC';

        $borrowedAt = null;
        if ($this->borrowed_at) {
            $borrowedAt = Carbon::instance($this->borrowed_at)
                ->setTimezone($tz)
                ->toIso8601String();
        }

        $created = null;
        if ($this->created_at) {
            $created = Carbon::instance($this->created_at)
                ->setTimezone($tz)
                ->toIso8601String();
        }

        $updated = null;
        if ($this->updated_at) {
            $updated = Carbon::instance($this->updated_at)
                ->setTimezone($tz)
                ->toIso8601String();
        }

        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'pengarang' => $this->pengarang,
            'penerbit' => $this->penerbit,
            'tahun_terbit' => $this->tahun_terbit,
            'jumlah_halaman' => $this->jumlah_halaman,
            'kategori' => $this->kategori,
            'isbn' => $this->isbn,
            'status' => $this->status,
            'borrowed_by' => $this->borrowed_by,
            'borrowed_at' => $borrowedAt,
            'created_at' => $created,
            'updated_at' => $updated,
        ];
    }
}
