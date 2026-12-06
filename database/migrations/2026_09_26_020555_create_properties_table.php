<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);

            $table->string('property_code', 20)
                ->unique();

            $table->string('property_type', 30);

            $table->string('contact_number', 20);

            $table->string('email', 255)
                ->nullable();

            $table->text('address');

            $table->string('landmark', 255)
                ->nullable();

            $table->string('city', 100);

            $table->string('state', 100);

            $table->string('pincode', 10);

            $table->string('status', 20)
                ->default('Active');

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('city');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};