<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->boolean('live_location_sharing')->default(false)->after('last_location_at');
            $table->timestamp('live_location_started_at')->nullable()->after('live_location_sharing');
            $table->timestamp('live_location_cancelled_at')->nullable()->after('live_location_started_at');
        });
    }

    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropColumn([
                'live_location_sharing',
                'live_location_started_at',
                'live_location_cancelled_at',
            ]);
        });
    }
};
