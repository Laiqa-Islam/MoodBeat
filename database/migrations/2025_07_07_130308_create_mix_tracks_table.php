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
        Schema::create('mix_tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mix_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('sound_effect_id')->constrained('sound_effects')->onDelete('cascade');
            $table->float('volume');
            $table->float('start_time');
            $table->integer('layer_order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mix_tracks');
    }
};
