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
            $table->string('nome_padre')->nullable()->after('codice_fiscale');
            $table->string('nome_madre')->nullable()->after('nome_padre');
            $table->string('telefono_padre', 30)->nullable()->after('nome_madre');
            $table->string('telefono_madre', 30)->nullable()->after('telefono_padre');
            $table->string('email_genitori')->nullable()->after('telefono_madre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bambinos', function (Blueprint $table) {
            $table->dropColumn([
                'nome_padre',
                'nome_madre',
                'telefono_padre',
                'telefono_madre',
                'email_genitori',
            ]);
        });
    }
};
