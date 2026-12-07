<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'brand', 'model', 'year', 'km_driven', 
        'expected_price', 'condition', 'description', 'image', 'status', 'admin_remarks', 'is_read_by_user'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

        public function images()
    {
        return $this->hasMany(SellRequestImage::class);
    }
}