<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showroom_settings', function (Blueprint $table) {
            $table->id();
            $table->string('showroom_name');
            $table->string('logo')->nullable();
            $table->string('contact_number', 20);
            $table->string('email');
            $table->text('address');
            $table->text('about_us');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showroom_settings');
    }
};