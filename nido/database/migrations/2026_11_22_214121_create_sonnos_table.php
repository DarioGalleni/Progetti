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
        Schema::create('sonni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bambino_id')->constrained('bambinos')->cascadeOnDelete();
            $table->date('data');
            $table->string('ore_mattina')->nullable();
            $table->string('ore_pomeriggio')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['bambino_id', 'data']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sonni');
    }
};
