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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('email_verified_at');
            $table->string('phone')->nullable()->after('email');
            $table->enum('current_role', ['user', 'manager', 'admin'])->nullable()->after('is_verified');
            $table->boolean('role_selected')->default(false)->after('current_role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_verified', 'phone', 'current_role', 'role_selected']);
        });
    }
};
