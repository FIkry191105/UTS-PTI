<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamars';

    protected $fillable = ['nama', 'harga_per_bulan', 'fasilitas'];

    public function kamars(): HasMany
    {
        return $this->hasMany(Kamar::class, 'tipe_kamar_id');
    }
}
