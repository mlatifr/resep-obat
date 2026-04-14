<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'prescription_id',
        'pharmacist_id',
        'total_amount',
        'payment_method',
        'status',
        'paid_at',
        'receipt_number',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pharmacist_id');
    }

    /**
     * Generate receipt number
     */
    public static function generateReceiptNumber(): string
    {
        return 'RCP' . now()->format('Ymd') . sprintf('%04d', Payment::where('created_at', '>=', now()->startOfDay())->count() + 1);
    }
}
