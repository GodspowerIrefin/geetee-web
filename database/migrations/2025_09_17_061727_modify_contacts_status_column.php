<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, change the column to a longer varchar to accommodate any existing data
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('status', 50)->default('pending')->change();
        });
        
        // Update any existing invalid status values
        DB::statement("UPDATE contacts SET status = 'pending' WHERE status NOT IN ('pending', 'in_progress', 'resolved', 'closed') OR status IS NULL");
        
        // Then modify the column to enum
        Schema::table('contacts', function (Blueprint $table) {
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'closed'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });
    }
};
