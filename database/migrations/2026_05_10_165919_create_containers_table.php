<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('container_number')->unique();
            $table->string('booking_number')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('voyage_number')->nullable();
            $table->string('shipping_line')->nullable();
            $table->enum('container_type',['20ft','40ft','40ft_hq','45ft'])->default('40ft');
            $table->string('origin_port');
            $table->string('destination_port');
            $table->string('destination_country',3)->nullable();
            $table->date('etd')->nullable();
            $table->date('eta')->nullable();
            $table->date('actual_departure')->nullable();
            $table->date('actual_arrival')->nullable();
            $table->date('gate_cutoff')->nullable();
            $table->enum('status',['open','loading','sealed','in_transit','arrived','cleared','delivered'])->default('open');
            $table->string('bl_number')->nullable();
            $table->unsignedInteger('max_capacity')->default(4);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('container_vehicle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('added_by')->constrained('users');
            $table->unsignedTinyInteger('position')->nullable();
            $table->timestamp('loaded_at')->nullable();
            $table->timestamps();
            $table->unique(['container_id','vehicle_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('container_vehicle');
        Schema::dropIfExists('containers');
    }
};
