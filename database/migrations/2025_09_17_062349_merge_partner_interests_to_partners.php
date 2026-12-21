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
        // Add new columns to partners table to accommodate partner_interests data (only if they don't exist)
        Schema::table('partners', function (Blueprint $table) {
            if (!Schema::hasColumn('partners', 'source')) {
                $table->enum('source', ['admin', 'interest'])->default('admin')->after('id');
            }
            if (!Schema::hasColumn('partners', 'interest_status')) {
                $table->enum('interest_status', ['pending', 'reviewed', 'contacted', 'approved', 'rejected'])->nullable()->after('status');
            }
        });

        // Migrate data from partner_interests to partners (only if table exists)
        if (Schema::hasTable('partner_interests')) {
            $partnerInterests = DB::table('partner_interests')->get();
            
            foreach ($partnerInterests as $interest) {
            // Map partnership types from partner_interests to partners format
            $partnershipTypeMapping = [
                'program_collaboration' => 'community',
                'sponsorship' => 'sponsor',
                'resource_sharing' => 'vendor',
                'joint_events' => 'community',
                'other' => 'other'
            ];
            
            $mappedPartnershipType = $partnershipTypeMapping[$interest->partnership_type] ?? 'other';
            
            DB::table('partners')->insert([
                'source' => 'interest',
                'name' => $interest->organization_name,
                'organization_name' => $interest->organization_name,
                'contact_person' => $interest->contact_person,
                'email' => $interest->email,
                'phone' => $interest->phone,
                'website' => $interest->website,
                'logo' => '', // Add logo field with empty string value
                'partnership_type' => $mappedPartnershipType,
                'message' => $interest->message,
                'interest_status' => $interest->status,
                'admin_notes' => $interest->admin_notes,
                'status' => false, // Set as inactive by default
                'is_approved' => $interest->status === 'approved',
                'featured' => false,
                'sort_order' => 0,
                'created_at' => $interest->created_at,
                'updated_at' => $interest->updated_at,
            ]);
        }
    }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove migrated data
        DB::table('partners')->where('source', 'interest')->delete();
        
        // Remove added columns
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn(['source', 'interest_status']);
        });
    }
};
