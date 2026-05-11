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
        Schema::create('loading_lists', function (Blueprint $table) {
            $table->id();
            $table->string('list_number')->unique();
            $table->foreignId('container_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->enum('status',['pending','in_progress','completed'])->default('pending');
            $table->date('scheduled_date')->nullable();
            $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loading_lists');
    }
};
