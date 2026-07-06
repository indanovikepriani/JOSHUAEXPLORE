<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    protected $fillable = ['destination_id', 'name', 'age', 'phone_number', 'identity_card_url', 'photo_path', 'price'];

    public function destination() {
        return $this->belongsTo(Destination::class);
    }
}