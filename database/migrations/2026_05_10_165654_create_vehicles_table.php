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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vin',17)->unique();
            $table->string('stock_number')->unique();
            $table->foreignId('buyer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('year',4);
            $table->string('make');
            $table->string('model');
            $table->string('trim')->nullable();
            $table->string('color')->nullable();
            $table->string('fuel_type')->nullable();
            $table->string('transmission')->nullable();
            $table->unsignedInteger('mileage')->nullable();
            $table->decimal('weight_lbs',8,2)->nullable();
            $table->string('title_status')->nullable();
            $table->string('title_number')->nullable();
            $table->string('auction_name')->nullable();
            $table->string('auction_lot')->nullable();
            $table->decimal('purchase_price',10,2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->string('origin_location')->nullable();
            $table->string('destination_port')->nullable();
            $table->enum('status',['pending','in_yard','inspected','selected','loading','loaded','in_transit','at_destination','delivered','cancelled'])->default('pending');
            $table->boolean('has_keys')->default(true);
            $table->boolean('has_title')->default(false);
            $table->boolean('is_running')->default(true);
            $table->boolean('catalytic_converter_present')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
