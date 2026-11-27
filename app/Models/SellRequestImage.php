<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellRequestImage extends Model
{
    use HasFactory;

    protected $fillable = ['sell_request_id', 'image_path'];

    public function sellRequest()
    {
        return $this->belongsTo(SellRequest::class);
    }
}