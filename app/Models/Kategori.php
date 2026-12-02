<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $fillable = ['nama','slug','tipe'];
    
    public function produksi():HasMany
    {
        return $this->hasMany(Produk::class);
    }
    public function jasas():HasMany
    {
        return $this->hasMany(Jasa::class);
    }
}
