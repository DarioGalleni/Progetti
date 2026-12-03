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
            $table->string('famiglia_password')->nullable()->after('nidi_gratis_toscana');
            $table->string('famiglia_domanda_segreta')->nullable()->after('famiglia_password');
            $table->string('famiglia_risposta_segreta')->nullable()->after('famiglia_domanda_segreta');
            $table->timestamp('famiglia_attivata_at')->nullable()->after('famiglia_risposta_segreta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bambinos', function (Blueprint $table) {
            $table->dropColumn([
                'famiglia_password',
                'famiglia_domanda_segreta',
                'famiglia_risposta_segreta',
                'famiglia_attivata_at',
            ]);
        });
    }
};
