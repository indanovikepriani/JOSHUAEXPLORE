<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'user_id',
        'destination_id',
        'rating',
        'comment',
    ];

    // Relasi: Satu review dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu review dimiliki oleh satu Destinasi
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}