<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_applications', function (Blueprint $table) {
            // Owner Information
            $table->string('full_name')->after('user_id');
            $table->enum('gender', ['male', 'female', 'other'])->after('full_name');
            $table->date('date_of_birth')->after('gender');
            $table->string('mobile_number')->after('date_of_birth');
            $table->string('email')->after('mobile_number');
            $table->text('home_address')->after('email');
            $table->string('profile_photo')->nullable()->after('home_address');
            
            // Business Type & Category
            $table->enum('business_type', ['individual', 'sole_proprietor', 'partnership', 'corporation'])->after('shop_name');
            $table->string('category')->after('business_type');
            $table->string('store_logo')->nullable()->after('description');
            $table->string('store_banner')->nullable()->after('store_logo');
            $table->string('province')->nullable()->after('city');
            $table->string('operating_hours')->nullable()->after('province');
            $table->text('pickup_address')->nullable()->after('operating_hours');
            
            // Verification Documents
            $table->string('government_id')->nullable()->after('pickup_address');
            $table->string('business_permit')->nullable()->after('government_id');
            $table->string('tax_id')->nullable()->after('business_permit');
            $table->string('dti_sec_registration')->nullable()->after('tax_id');
            $table->string('proof_of_address')->nullable()->after('dti_sec_registration');
            $table->string('bank_statement')->nullable()->after('proof_of_address');
            
            // Payout Information
            $table->string('bank_name')->nullable()->after('bank_statement');
            $table->string('account_name')->nullable()->after('bank_name');
            $table->string('account_number')->nullable()->after('account_name');
            $table->string('ewallet_type')->nullable()->after('account_number');
            $table->string('ewallet_number')->nullable()->after('ewallet_type');
            
            // Delivery Settings
            $table->enum('shipping_method', ['own_rider', 'platform_rider', 'both'])->default('platform_rider')->after('ewallet_number');
            $table->decimal('delivery_radius', 8, 2)->nullable()->after('shipping_method');
            $table->text('return_policy')->nullable()->after('delivery_radius');
            $table->boolean('cod_available')->default(true)->after('return_policy');
            
            // Agreements
            $table->boolean('terms_accepted')->default(false)->after('cod_available');
            $table->boolean('privacy_accepted')->default(false)->after('terms_accepted');
        });
    }

    public function down(): void
    {
        Schema::table('seller_applications', function (Blueprint $table) {
            $table->dropColumn([
                'full_name', 'gender', 'date_of_birth', 'mobile_number', 'email', 'home_address', 'profile_photo',
                'business_type', 'category', 'store_logo', 'store_banner', 'province', 'operating_hours', 'pickup_address',
                'government_id', 'business_permit', 'tax_id', 'dti_sec_registration', 'proof_of_address', 'bank_statement',
                'bank_name', 'account_name', 'account_number', 'ewallet_type', 'ewallet_number',
                'shipping_method', 'delivery_radius', 'return_policy', 'cod_available',
                'terms_accepted', 'privacy_accepted'
            ]);
        });
    }
};
