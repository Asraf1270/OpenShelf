<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;

class SellBook extends Model
{
    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'final_price' => 'decimal:2',
        'views' => 'integer',
        'locked_at' => 'datetime',
        'sold_at' => 'datetime',
    ];

    public static function categories(): array
    {
        return [
            'Fiction',
            'Self Development',
            'Science',
            'Religion',
            'Islamic',
            'Technology',
            'Business',
            'Health',
            'Arts',
            'Education',
            'History',
            'Biography',
            'Law',
        ];
    }

    public static function conditions(): array
    {
        return [
            'New' => 'Brand new, never read',
            'Like New' => 'Perfect condition, no wear',
            'Very Good' => 'Minor wear, clean copy',
            'Good' => 'Normal wear, may have markings',
            'Acceptable' => 'Well-read, usable condition',
            'Poor' => 'Damaged, but readable',
        ];
    }

    public static function generateUniqueId(): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ123456789';

        do {
            $bookId = 'SB';
            for ($i = 0; $i < 8; $i++) {
                $bookId .= $characters[random_int(0, strlen($characters) - 1)];
            }
        } while (static::query()->where('id', $bookId)->exists());

        return $bookId;
    }

    public static function calculateFinalPrice(float $price, ?string $discountType, ?float $discountValue): float
    {
        $price = max(0, round($price, 2));

        if (! $discountType || $discountValue === null || $discountValue <= 0) {
            return $price;
        }

        if ($discountType === 'percent') {
            $percent = min(99, max(0, $discountValue));
            return max(0, round($price * (1 - ($percent / 100)), 2));
        }

        if ($discountType === 'flat') {
            return max(0, round($price - $discountValue, 2));
        }

        return $price;
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function sellRequests()
    {
        return $this->hasMany(SellRequest::class, 'sell_book_id');
    }

    public function activeRequest()
    {
        return $this->hasOne(SellRequest::class, 'sell_book_id')
            ->where('status', 'locked')
            ->latest('created_at');
    }

    public function hasDiscount(): bool
    {
        return (float) $this->final_price < (float) $this->price;
    }

    public function getDiscountBadgeTextAttribute(): ?string
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        if ($this->discount_type === 'percent' && (float) $this->discount_value > 0) {
            return rtrim(rtrim(number_format((float) $this->discount_value, 1), '0'), '.') . '% OFF';
        }

        $saved = (float) $this->price - (float) $this->final_price;

        return '৳' . number_format($saved, 0) . ' OFF';
    }

    public function getCoverUrlAttribute(): string
    {
        return ImageUrl::cover($this->cover_image);
    }

    public function getDetailCoverUrlAttribute(): string
    {
        if (empty($this->cover_image)) {
            return asset('images/default-book-cover.jpg');
        }

        $filename = basename(ltrim($this->cover_image, '/'));
        $diskName = config('filesystems.default', 'local');

        if ($diskName === 'r2' || $diskName === 's3') {
            $baseUrl = config("filesystems.disks.{$diskName}.url");
            if (! empty($baseUrl)) {
                return rtrim($baseUrl, '/') . '/book_cover/' . $filename;
            }

            return ImageUrl::cover($this->cover_image);
        }

        foreach ([
            'storage/book_cover/' . $filename,
            'storage/book_cover/thumb_' . $filename,
            'storage/uploads/book_cover/' . $filename,
            'storage/uploads/book_cover/thumb_' . $filename,
        ] as $path) {
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return asset('images/default-book-cover.jpg');
    }

    public function getHallNameAttribute(): string
    {
        if ($this->relationLoaded('owner') && $this->owner) {
            return $this->owner->hall_name;
        }

        return (new User(['hall' => $this->hall]))->hall_name;
    }
}
