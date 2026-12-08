<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('category_id')->constrained();
                $table->string('title', 200);
                $table->text('description');
                $table->decimal('price', 12, 2);
                $table->string('address');
                $table->string('city', 100);
                $table->string('state', 50);
                $table->string('zip_code', 10);
                $table->enum('operation_type', ['sale', 'rent'])->default('sale');
                $table->integer('bedrooms')->default(0);
                $table->integer('bathrooms')->default(0);
                $table->decimal('area_sqm', 10, 2)->nullable();
                $table->enum('property_status', ['available', 'reserved', 'sold', 'rented'])->default('available');
                $table->boolean('featured')->default(false);
                $table->tinyInteger('status')->default(1);
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
