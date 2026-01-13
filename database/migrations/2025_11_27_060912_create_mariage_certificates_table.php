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
        Schema::create('marriage_certificates', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('certificate_number')->unique();
            $table->foreignId('husband_id')->constrained('citizens');
            $table->foreignId('wife_id')->constrained('citizens');
            $table->date('date_of_marriage');
            $table->string('place_of_marriage');
            $table->string('qr_code')->nullable();
            $table->foreignId('registrar_id')->constrained('registrars');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mariage_certificates');
    }
};
