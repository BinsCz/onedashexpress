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
        Schema::create('rider_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Personal Information
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('date_of_birth');
            $table->enum('civil_status', ['single', 'married', 'widowed', 'separated']);
            $table->string('nationality')->default('Filipino');
            $table->string('profile_photo')->nullable();
            
            // Contact Information
            $table->string('mobile_number');
            $table->string('alternate_contact')->nullable();
            $table->json('current_address');
            
            // Identification
            $table->string('id_type');
            $table->string('id_number');
            $table->string('id_front_image');
            $table->string('id_back_image');
            $table->string('selfie_with_id');
            
            // Vehicle Information
            $table->enum('vehicle_type', ['motorcycle', 'bicycle', 'car']);
            $table->string('vehicle_brand');
            $table->string('vehicle_model');
            $table->string('plate_number')->nullable();
            $table->string('vehicle_color');
            $table->string('or_cr_upload')->nullable();
            $table->string('license_number')->nullable();
            $table->date('license_expiry')->nullable();
            
            // Emergency Contact
            $table->json('emergency_contact');
            
            // Work Information
            $table->string('preferred_area');
            $table->json('availability_schedule')->nullable();
            $table->enum('employment_type', ['full-time', 'part-time']);
            $table->boolean('has_experience')->default(false);
            $table->integer('years_experience')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rider_profiles');
    }
};
