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
        Schema::table('permissions', function (Blueprint $table) {
            $table->string('slug')->unique()->after('name');
            $table->string('module')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('status')->default('active');
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->string('status')->default('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'module', 'description', 'status']);
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn(['description', 'status']);
        });
    }
};
