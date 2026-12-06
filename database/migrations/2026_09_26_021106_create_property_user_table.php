<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->restrictOnDelete();

            $table->string('status', 20)
                ->default('Active');

            $table->timestamps();

            $table->unique([
                'property_id',
                'user_id',
            ]);

            $table->index('user_id');
            $table->index('role_id');

            $table->index([
                'property_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_user');
    }
};