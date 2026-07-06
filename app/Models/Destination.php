<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = ['title', 'description', 'location', 'price_range', 'image_path'];

    public function tourGuides() {
        return $this->hasMany(TourGuide::class);
    }
    public function reviews() {
        return $this->hasMany(Review::class)->latest();
    }
}