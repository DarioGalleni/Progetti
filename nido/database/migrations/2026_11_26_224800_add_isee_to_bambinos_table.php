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
            $table->decimal('isee_valore', 10, 2)->nullable()->after('email_genitori');
            $table->string('isee_protocollo', 100)->nullable()->after('isee_valore');
            $table->date('isee_scadenza')->nullable()->after('isee_protocollo');
            $table->boolean('nidi_gratis_toscana')->default(true)->after('isee_scadenza');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bambinos', function (Blueprint $table) {
            $table->dropColumn([
                'isee_valore',
                'isee_protocollo',
                'isee_scadenza',
                'nidi_gratis_toscana',
            ]);
        });
    }
};
