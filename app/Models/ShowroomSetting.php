<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShowroomSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'showroom_name',
        'logo',
        'contact_number',
        'alternate_contact',
        'whatsapp_number',
        'email',
        'business_hours',
        'address',
        'google_maps_link',
        'instagram_link',
        'facebook_link',
        'about_us',
    ];

    public static function getSetting(): self
    {
        return static::first() ?? new static([
            'showroom_name' => 'Second Hand Bike Showroom',
            'contact_number' => '+91 00000 00000',
            'email' => 'info@example.com',
            'address' => 'Your Address Here',
            'about_us' => 'About us content here.',
        ]);
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }

        return 'https://via.placeholder.com/100x100?text=Logo';
    }
}