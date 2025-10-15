<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/2024_06_01_000000_create_missions_table.php
public function up()
{
    Schema::create('missions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();
        $table->string('purpose');
        $table->string('destination');
        $table->string('means_of_transport');
        $table->date('departure_date');
        $table->date('returning_date');
        $table->integer('duration');
        $table->string('account_number')->nullable();
        $table->text('mission_allowances');
        $table->foreignId('teacher_id')->constrained('users');
        $table->foreignId('supervisor_id')->constrained('users');
        $table->string('status')->default('pending'); 
        $table->string('daf_approval')->default('pending');
        $table->string('teacher_approval')->default('pending');
        $table->string('supervisor_approval')->default('pending');
        $table->string('destination_approval')->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
