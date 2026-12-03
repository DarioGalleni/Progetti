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
        Schema::create('pagamenti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bambino_id')->constrained('bambinos')->cascadeOnDelete();
            $table->string('mese_riferimento', 7); // es. 2026-09
            $table->string('titolo_mese', 50); // es. Settembre 2026
            $table->decimal('importo', 8, 2);
            $table->date('data_pagamento');
            $table->string('metodo_pagamento')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['bambino_id', 'mese_riferimento']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagamenti');
    }
};
