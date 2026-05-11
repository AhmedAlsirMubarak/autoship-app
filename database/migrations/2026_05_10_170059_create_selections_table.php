<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('selections', function (Blueprint $table) {
            $table->id();
            $table->string('selection_code')->unique();
            $table->foreignId('buyer_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->enum('status',['draft','submitted','approved','processing','completed','cancelled'])->default('draft');
            $table->text('buyer_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('selection_vehicle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('selection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->decimal('agreed_price',10,2)->nullable();
            $table->string('currency',3)->default('USD');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('selection_vehicle'); Schema::dropIfExists('selections'); }
};
