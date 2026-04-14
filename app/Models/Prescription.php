<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'examination_id',
        'doctor_id',
        'pharmacist_id',
        'status',
        'served_at',
        'notes',
    ];

    protected $casts = [
        'served_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pharmacist_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Calculate total prescription amount
     */
    public function getTotalAmount(): float
    {
        return $this->items->sum('total_price');
    }

    /**
     * Check if prescription can be modified
     */
    public function canBeModified(): bool
    {
        return $this->status === 'pending';
    }
}
