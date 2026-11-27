<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnquiryMessage extends Model
{
    use HasFactory;

    protected $fillable = ['enquiry_id', 'user_id', 'message', 'is_read'];

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class);
    }
}