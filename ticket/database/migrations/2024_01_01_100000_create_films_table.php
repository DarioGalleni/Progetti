<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('titolo');
            $table->text('descrizione');
            $table->string('genere');
            $table->integer('durata'); // in minuti
            $table->string('regista');
            $table->string('anno', 4)->nullable();
            $table->string('locandina')->nullable(); // path immagine
            $table->decimal('voto', 3, 1)->nullable(); // es. 8.5
            $table->boolean('attivo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
