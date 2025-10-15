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
        Schema::create('mission_confirmations', function (Blueprint $table) {
          $table->id();
        $table->foreignId('mission_id')->constrained();
        $table->foreignId('user_id')->constrained();
        $table->string('confirmation_type'); // supervisor, destination_institution
        $table->timestamp('confirmed_at')->nullable();
        $table->text('comments')->nullable();
        $table->timestamp('arrival_time')->nullable();
        $table->timestamp('departure_time')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_confirmations');
    }
};
