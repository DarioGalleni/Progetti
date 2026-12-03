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
        Schema::create('giorni_chiusura', function (Blueprint $table) {
            $table->id();
            $table->date('data')->unique();
            $table->string('motivo', 150)->default('Chiusura straordinaria');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('giorni_chiusura');
    }
};
