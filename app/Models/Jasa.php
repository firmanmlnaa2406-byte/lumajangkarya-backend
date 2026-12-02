<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Jasa extends Model
{
    protected $fillable = [
        'umkm_id',
        'kategori_id',
        'nama',
        'slug',
        'deskripsi',
        'harga_mulai',
        'foto',
    ];

    protected $appends = ['foto_url'];

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->foto ? Storage::disk('public')->url($this->foto) : null
        );
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}