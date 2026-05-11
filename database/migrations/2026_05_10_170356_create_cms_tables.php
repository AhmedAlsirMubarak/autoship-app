<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id(); $table->string('key')->unique(); $table->string('group')->default('general');
            $table->string('label'); $table->enum('type',['text','textarea','email','phone','url','boolean'])->default('text');
            $table->longText('value')->nullable(); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps();
        });
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id(); $table->string('title')->nullable(); $table->text('caption')->nullable();
            $table->string('path'); $table->string('category')->default('general');
            $table->boolean('is_published')->default(true); $table->unsignedSmallInteger('sort_order')->default(0);
            $table->foreignId('uploaded_by')->constrained('users'); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id(); $table->string('client_name'); $table->string('client_title')->nullable();
            $table->string('client_company')->nullable(); $table->string('client_country')->nullable();
            $table->text('quote'); $table->unsignedTinyInteger('rating')->default(5);
            $table->boolean('is_published')->default(true); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps();
        });
        Schema::create('contact_submissions', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email'); $table->string('phone')->nullable();
            $table->string('company')->nullable(); $table->string('country')->nullable(); $table->string('subject');
            $table->text('message'); $table->enum('status',['new','read','replied','archived'])->default('new');
            $table->text('admin_notes')->nullable(); $table->timestamp('read_at')->nullable(); $table->timestamps();
        });
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email'); $table->string('phone')->nullable();
            $table->string('company')->nullable(); $table->string('country'); $table->string('vehicle_year')->nullable();
            $table->string('vehicle_make')->nullable(); $table->string('vehicle_model')->nullable();
            $table->unsignedSmallInteger('vehicle_quantity')->default(1);
            $table->string('origin_country'); $table->string('destination_country'); $table->string('destination_port')->nullable();
            $table->enum('service_type',['container','roro','air','not_sure'])->default('not_sure');
            $table->text('additional_info')->nullable();
            $table->enum('status',['new','reviewing','quoted','converted','declined'])->default('new');
            $table->text('admin_notes')->nullable(); $table->timestamps();
        });
    }
    public function down(): void {
        foreach(['quote_requests','contact_submissions','testimonials','gallery_images','site_settings'] as $t) Schema::dropIfExists($t);
    }
};
