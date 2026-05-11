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
        Schema::create('condition_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inspected_by')->constrained('users');
            $table->timestamp('inspected_at');
            $table->enum('body_condition',['excellent','good','fair','poor'])->nullable();
            $table->boolean('front_damage')->default(false);
            $table->boolean('rear_damage')->default(false);
            $table->boolean('left_damage')->default(false);
            $table->boolean('right_damage')->default(false);
            $table->boolean('top_damage')->default(false);
            $table->boolean('undercarriage_damage')->default(false);
            $table->boolean('windshield_cracked')->default(false);
            $table->boolean('windows_ok')->default(true);
            $table->enum('engine_condition',['ok','leaking','not_running','missing'])->default('ok');
            $table->enum('transmission_condition',['ok','slipping','not_working'])->default('ok');
            $table->boolean('battery_present')->default(true);
            $table->boolean('spare_tire_present')->default(false);
            $table->enum('interior_condition',['excellent','good','fair','poor'])->nullable();
            $table->boolean('airbag_deployed')->default(false);
            $table->unsignedTinyInteger('key_count')->default(1);
            $table->text('damage_description')->nullable();
            $table->text('inspector_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('condition_reports');
    }
};
