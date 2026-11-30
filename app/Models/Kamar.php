<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    protected $table = 'kamars';

    protected $fillable = ['nomor_kamar', 'tipe_kamar_id', 'status'];

    public function tipeKamar(): BelongsTo
    {
        return $this->belongsTo(TipeKamar::class, 'tipe_kamar_id');
    }

    // riwayat semua penghuni yang pernah menempati kamar ini
    public function penghunis(): HasMany
    {
        return $this->hasMany(Penghuni::class, 'kamar_id');
    }
}
