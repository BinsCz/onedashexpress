<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->timestamp('estimated_delivery_at')->nullable()->after('delivered_at');
            $table->string('eta_note')->nullable()->after('estimated_delivery_at');

            $table->decimal('last_lat', 10, 7)->nullable()->after('eta_note');
            $table->decimal('last_lng', 10, 7)->nullable()->after('last_lat');
            $table->timestamp('last_location_at')->nullable()->after('last_lng');
        });
    }

    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropColumn([
                'estimated_delivery_at',
                'eta_note',
                'last_lat',
                'last_lng',
                'last_location_at',
            ]);
        });
    }
};

