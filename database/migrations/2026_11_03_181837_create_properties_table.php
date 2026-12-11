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
            $table->foreignId('owner_id')->constrained('owners')->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('type')->default('apartment'); // apartment, house, commercial, studio, land
            $table->string('address');
            $table->string('number', 20);
            $table->string('complement')->nullable();
            $table->string('neighborhood');
            $table->string('city');
            $table->string('state', 2);
            $table->string('zip_code', 15);
            $table->unsignedSmallInteger('bedrooms')->default(1);
            $table->unsignedSmallInteger('bathrooms')->default(1);
            $table->unsignedSmallInteger('parking_spaces')->default(0);
            $table->decimal('area_sqm', 8, 2)->default(0);
            $table->decimal('suggested_rent', 10, 2);
            $table->decimal('condo_fee', 10, 2)->default(0);
            $table->decimal('iptu_fee', 10, 2)->default(0);
            $table->string('status')->default('available'); // available, rented, maintenance, inactive
            $table->text('description')->nullable();
            $table->timestamps();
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
