<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_category_service', function (Blueprint $table) {
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->foreignId('service_category_id')->constrained('service_categories')->cascadeOnDelete();
            $table->primary(['service_id', 'service_category_id']);
        });

        if (Schema::hasColumn('services', 'category_id')) {
            $pairs = DB::table('services')
                ->whereNotNull('category_id')
                ->select(['id', 'category_id'])
                ->get();

            foreach ($pairs as $pair) {
                DB::table('service_category_service')->updateOrInsert([
                    'service_id' => $pair->id,
                    'service_category_id' => $pair->category_id,
                ], []);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_category_service');
    }
};

