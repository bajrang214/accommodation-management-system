<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_id')
                ->unique()
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rent_due_day')
                ->default(5);

            $table->unsignedTinyInteger('grace_period_days')
                ->default(3);

            $table->boolean('late_fee_enabled')
                ->default(true);

            $table->string('late_fee_type', 20)
                ->nullable()
                ->default('Per Day');

            $table->decimal('late_fee_amount', 10, 2)
                ->nullable()
                ->default(100.00);

            $table->boolean('proration_enabled')
                ->default(true);

            $table->boolean('automatic_rent_generation')
                ->default(true);

            $table->string('complaint_qr_token', 64)
                ->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_settings');
    }
};