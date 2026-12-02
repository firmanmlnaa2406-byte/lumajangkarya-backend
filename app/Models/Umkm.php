<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Umkm extends Model
{
    protected $fillable = [
        'user_id',
        'nama_usaha',
        'slug',
        'deskripsi',
        'alamat',
        'kecamatan',
        'latitude',
        'longitude',
        'no_whatsapp',
        'logo',
    ];

    protected $appends = ['logo_url'];

    protected function logoUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->logo ? Storage::disk('public')->url($this->logo) : null
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class);
    }

    public function jasas(): HasMany
    {
        return $this->hasMany(Jasa::class);
    }
}