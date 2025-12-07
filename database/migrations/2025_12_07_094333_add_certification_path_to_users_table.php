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
            // Add certification_path column
            $table->string('certification_path', 255)->nullable()->after('avatar_path');
            
            // Update role enum to include 'professional'
            $table->enum('role', ['user', 'admin', 'professional'])->default('user')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop certification_path column
            $table->dropColumn('certification_path');
            
            // Revert role enum back to original values
            $table->enum('role', ['user', 'admin'])->default('user')->change();
        });
    }
};
