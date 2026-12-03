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
        Schema::table('pagamenti', function (Blueprint $table) {
            $table->boolean('ricevuta_disponibile')->default(false)->after('note');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagamenti', function (Blueprint $table) {
            $table->dropColumn('ricevuta_disponibile');
        });
    }
};
