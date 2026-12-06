<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_module_permissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->foreignId('module_id')
                ->constrained('modules')
                ->restrictOnDelete();

            $table->foreignId('permission_id')
                ->constrained('permissions')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                [
                    'property_id',
                    'module_id',
                    'permission_id',
                ],
                'property_module_permission_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_module_permissions');
    }
};