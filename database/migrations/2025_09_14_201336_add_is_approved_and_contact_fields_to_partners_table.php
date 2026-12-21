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
        Schema::table('partners', function (Blueprint $table) {
            $table->string('organization_name')->nullable()->after('name');
            $table->string('contact_person')->nullable()->after('organization_name');
            $table->string('email')->nullable()->after('contact_person');
            $table->string('phone')->nullable()->after('email');
            $table->enum('partnership_type', ['sponsor', 'vendor', 'community', 'academic', 'government', 'other'])->nullable()->after('website');
            $table->text('message')->nullable()->after('description');
            $table->boolean('is_approved')->default(true)->after('status');
            $table->text('admin_notes')->nullable()->after('is_approved');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn([
                'organization_name',
                'contact_person',
                'email',
                'phone',
                'partnership_type',
                'message',
                'is_approved',
                'admin_notes'
            ]);
        });
    }
};
