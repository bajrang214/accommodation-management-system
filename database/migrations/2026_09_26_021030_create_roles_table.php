<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->string('description', 255)
                ->nullable();

            $table->string('status', 20)
                ->default('Active');

            $table->timestamps();
            $table->softDeletes();

            $table->unique([
                'property_id',
                'name',
            ]);

            $table->index([
                'property_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};