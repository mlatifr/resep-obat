<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineCache extends Model
{
    protected $fillable = [
        'medicine_id',
        'name',
        'prices',
        'cached_at',
        'expires_at',
    ];

    protected $casts = [
        'prices' => 'array',
        'cached_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}
