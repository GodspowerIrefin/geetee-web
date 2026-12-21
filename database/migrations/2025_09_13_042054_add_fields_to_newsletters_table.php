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
        Schema::table('newsletters', function (Blueprint $table) {
            $table->timestamp('subscribed_at')->nullable()->after('unsubscribed_at');
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->boolean('is_active')->default(true)->after('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('newsletters', function (Blueprint $table) {
            $table->dropColumn(['subscribed_at', 'user_agent', 'is_active']);
        });
    }
};
