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
            $table->decimal('retta_mensile', 8, 2)->nullable()->after('frequenza');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bambinos', function (Blueprint $table) {
            $table->dropColumn('retta_mensile');
        });
    }
};
