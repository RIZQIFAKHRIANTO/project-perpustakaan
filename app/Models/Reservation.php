<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'buku_id',
        'reservation_date',
        'expiration_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'expiration_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function isExpired(): bool
    {
        return $this->expiration_date->isPast() && $this->status === 'active';
    }

    public function markAsExpired(): bool
    {
        if ($this->isExpired()) {
            return $this->update(['status' => 'expired']);
        }
        return false;
    }
}
