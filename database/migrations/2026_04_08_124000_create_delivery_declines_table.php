<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_declines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rider_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['delivery_id', 'rider_id']);
            $table->index(['rider_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_declines');
    }
};

