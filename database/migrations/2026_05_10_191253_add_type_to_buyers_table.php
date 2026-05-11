<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buyers', function (Blueprint $table) {
            $table->enum('type', ['company', 'individual'])->default('company')->after('buyer_code');
            $table->string('company_name')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('buyers', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->string('company_name')->nullable(false)->change();
        });
    }
};
