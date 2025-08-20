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
        Schema::create('mix_vocals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mix_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('vocal_id')->constrained()->onDelete('cascade');
            $table->float('volume');
            $table->float('start_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mix_vocals');
    }
};
