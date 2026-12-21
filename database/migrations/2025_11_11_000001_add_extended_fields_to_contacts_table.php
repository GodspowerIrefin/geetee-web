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
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'service_required')) {
                $table->string('service_required')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('contacts', 'preferred_datetime')) {
                $table->dateTime('preferred_datetime')->nullable()->after('service_required');
            }
            if (!Schema::hasColumn('contacts', 'agency_name_ori')) {
                $table->string('agency_name_ori')->nullable()->after('preferred_datetime');
            }
            if (!Schema::hasColumn('contacts', 'location')) {
                $table->string('location')->nullable()->after('agency_name_ori');
            }
            if (!Schema::hasColumn('contacts', 'notes')) {
                $table->text('notes')->nullable()->after('message');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (Schema::hasColumn('contacts', 'service_required')) {
                $table->dropColumn('service_required');
            }
            if (Schema::hasColumn('contacts', 'preferred_datetime')) {
                $table->dropColumn('preferred_datetime');
            }
            if (Schema::hasColumn('contacts', 'agency_name_ori')) {
                $table->dropColumn('agency_name_ori');
            }
            if (Schema::hasColumn('contacts', 'location')) {
                $table->dropColumn('location');
            }
            if (Schema::hasColumn('contacts', 'notes')) {
                $table->dropColumn('notes');
            }
        });
    }
};

