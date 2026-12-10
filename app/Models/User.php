<?php

namespace App\Models;

use App\Support\ImageUrl;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    protected $hidden = [
        'password_hash',
        'otp_code',
        'otp_expiry',
        'fcm_token',
        'rejection_reason',
        'verified_by',
        'remember_token',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'otp_expiry' => 'datetime',
        'boipoka_badge' => 'integer',
        'boipoka_position' => 'integer',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'owner_id');
    }

    public function sellBooks()
    {
        return $this->hasMany(SellBook::class, 'owner_id');
    }

    public function sellRequestsReceived()
    {
        return $this->hasMany(SellRequest::class, 'owner_id');
    }

    public function sellRequestsSent()
    {
        return $this->hasMany(SellRequest::class, 'buyer_id');
    }

    public function getProfileImageUrlAttribute(): string
    {
        return ImageUrl::avatar($this->profile_pic);
    }

    public function getHallNameAttribute(): string
    {
        $halls = [
            '1' => 'Amar Ekushey Hall',
            '2' => 'Dr. Muhammad Shahidullah Hall',
            '3' => 'Fazlul Huq Muslim Hall',
            '4' => 'Salimullah Muslim Hall',
            '5' => 'Shahid Sergeant Zahurul Haq Hall',
            '6' => 'Haji Muhammad Mohsin Hall',
            '7' => 'Sir A.F. Rahman Hall',
            '8' => 'Masterda Surja Sen Hall',
            '9' => 'Kobi Jashimuddin Hall',
            '10' => 'Muktijoddha Ziaur Rahman Hall',
            '11' => 'Shaheed Sharif Osman Hadi Hall',
            '12' => 'Bijoy Ekattor Hall',
            '13' => 'Jagannath Hall',
            '14' => 'Ruqayyah Hall',
            '15' => 'Shamsun Nahar Hall',
            '16' => 'Bangladesh-Kuwait Maitree Hall',
            '17' => 'Begum Fazilatunnesa Mujib Hall',
            '18' => 'Kobi Sufiya Kamal Hall',
        ];

        return $halls[$this->hall] ?? 'N/A';
    }
}
