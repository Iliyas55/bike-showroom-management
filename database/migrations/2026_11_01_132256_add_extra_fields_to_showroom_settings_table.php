<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('showroom_settings', function (Blueprint $table) {
            $table->string('alternate_contact', 20)->nullable()->after('contact_number');
            $table->string('whatsapp_number', 20)->nullable()->after('alternate_contact');
            $table->string('business_hours')->nullable()->after('email');
            $table->text('google_maps_link')->nullable()->after('address');
            $table->string('instagram_link')->nullable()->after('google_maps_link');
            $table->string('facebook_link')->nullable()->after('instagram_link');
        });
    }

    public function down(): void
    {
        Schema::table('showroom_settings', function (Blueprint $table) {
            $table->dropColumn([
                'alternate_contact',
                'whatsapp_number',
                'business_hours',
                'google_maps_link',
                'instagram_link',
                'facebook_link',
            ]);
        });
    }
};