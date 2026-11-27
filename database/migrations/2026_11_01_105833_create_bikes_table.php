<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bikes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('model');
            $table->integer('year');
            $table->integer('registration_year');
            $table->integer('km_driven');
            $table->enum('fuel_type', ['Petrol', 'Electric', 'CNG']);
            $table->integer('engine_cc')->nullable();
            $table->enum('condition', ['Excellent', 'Good', 'Fair']);
            $table->decimal('price', 10, 2);
            $table->text('description');
            $table->enum('status', ['available', 'sold'])->default('available');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['brand_id', 'category_id']);
            $table->index('status');
            $table->index('price');
            $table->index('year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bikes');
    }
};