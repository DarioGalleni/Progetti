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
        Schema::table('bambinos', function (Blueprint $table) {
            $table->index('codice_fiscale', 'bambinos_codice_fiscale_idx');
            $table->index(['cognome', 'nome'], 'bambinos_cognome_nome_idx');
            $table->index('data_di_nascita', 'bambinos_data_nascita_idx');
        });

        Schema::table('presenze', function (Blueprint $table) {
            $table->index('data', 'presenze_data_idx');
        });

        Schema::table('pasti', function (Blueprint $table) {
            $table->index('data', 'pasti_data_idx');
        });

        Schema::table('sonni', function (Blueprint $table) {
            $table->index('data', 'sonni_data_idx');
        });

        Schema::table('pagamenti', function (Blueprint $table) {
            $table->index('mese_riferimento', 'pagamenti_mese_idx');
            $table->index(['bambino_id', 'ricevuta_disponibile', 'mese_riferimento'], 'pagamenti_famiglia_ricevute_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bambinos', function (Blueprint $table) {
            $table->dropIndex('bambinos_codice_fiscale_idx');
            $table->dropIndex('bambinos_cognome_nome_idx');
            $table->dropIndex('bambinos_data_nascita_idx');
        });

        Schema::table('presenze', function (Blueprint $table) {
            $table->dropIndex('presenze_data_idx');
        });

        Schema::table('pasti', function (Blueprint $table) {
            $table->dropIndex('pasti_data_idx');
        });

        Schema::table('sonni', function (Blueprint $table) {
            $table->dropIndex('sonni_data_idx');
        });

        Schema::table('pagamenti', function (Blueprint $table) {
            $table->dropIndex('pagamenti_mese_idx');
            $table->dropIndex('pagamenti_famiglia_ricevute_idx');
        });
    }
};
