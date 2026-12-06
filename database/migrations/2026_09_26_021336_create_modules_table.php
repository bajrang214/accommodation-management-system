<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('modules')
                ->restrictOnDelete();

            $table->string('name', 100);

            $table->string('route_name', 150)
                ->nullable();

            $table->string('icon', 100)
                ->nullable();

            $table->unsignedSmallInteger('sort_order')
                ->default(0);

            $table->string('status', 20)
                ->default('Active');

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'status',
                'sort_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};