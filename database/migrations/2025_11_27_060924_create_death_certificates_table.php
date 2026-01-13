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
        Schema::create('death_certificates', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('certificate_number')->unique();
            $table->foreignId('citizen_id')->constrained('citizens');
            $table->date('date_of_death');
            $table->string('place_of_death');
            $table->string('cause_of_death')->nullable();
            $table->string('qr_code')->nullable();
            $table->foreignId('registrar_id')->constrained('registrars');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('death_certificates');
    }
};
