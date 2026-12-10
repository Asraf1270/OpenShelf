<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;

class SellRequest extends Model
{
    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];

    protected $casts = [
        'agreed_price' => 'decimal:2',
        'cancelled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public static function generateUniqueId(): string
    {
        do {
            $requestId = 'SREQ' . time() . strtoupper(bin2hex(random_bytes(3)));
        } while (static::query()->where('id', $requestId)->exists());

        return $requestId;
    }

    public function sellBook()
    {
        return $this->belongsTo(SellBook::class, 'sell_book_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function getCoverUrlAttribute(): string
    {
        return ImageUrl::cover($this->book_cover);
    }

    public function isLocked(): bool
    {
        return $this->status === 'locked';
    }
}
