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
            // Personal Information
            $table->string('phone')->nullable();
            $table->string('alt_email')->nullable();
            $table->string('country')->nullable();
            $table->text('dietary')->nullable();
            $table->text('accessibility')->nullable();

            // Emergency Contact
            $table->string('emergency_name')->nullable();
            $table->string('emergency_relation')->nullable();
            $table->string('emergency_email')->nullable();
            $table->string('emergency_phone')->nullable();

            // Postal Information
            $table->text('permanent_address')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('postal_country')->nullable();

            // Academic Information
            $table->string('current_position')->nullable();
            $table->string('academic_affiliation')->nullable();
            $table->string('city')->nullable();
            $table->string('academic_country')->nullable();
            $table->string('highest_qualification')->nullable();
            $table->string('website')->nullable();
            $table->string('orcid', 50)->nullable();
            $table->string('researcher_id', 50)->nullable();
            $table->string('scopus_id', 50)->nullable();
            $table->string('google_scholar')->nullable();
            $table->string('h_index', 10)->nullable();
            $table->integer('publications')->nullable();
            $table->text('research_interest')->nullable();
            $table->text('achievements')->nullable();
            $table->text('key_publications')->nullable();

            // Avatar
            $table->string('avatar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'alt_email', 'country', 'dietary', 'accessibility',
                'emergency_name', 'emergency_relation', 'emergency_email', 'emergency_phone',
                'permanent_address', 'postal_code', 'postal_country', 'current_position',
                'academic_affiliation', 'city', 'academic_country', 'highest_qualification',
                'website', 'orcid', 'researcher_id', 'scopus_id', 'google_scholar',
                'h_index', 'publications', 'research_interest', 'achievements',
                'key_publications', 'avatar'
            ]);
        });
    }
};
