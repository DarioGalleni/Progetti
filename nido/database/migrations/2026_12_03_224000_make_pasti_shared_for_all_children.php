<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $pastiUnici = [];

        if (Schema::hasTable('pasti')) {
            $righe = DB::table('pasti')
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get(['data', 'piatto', 'frutta', 'note', 'created_at', 'updated_at']);

            foreach ($righe as $riga) {
                $dataNormalizzata = substr((string) $riga->data, 0, 10);

                if (! isset($pastiUnici[$dataNormalizzata])) {
                    $pastiUnici[$dataNormalizzata] = [
                        'data' => $dataNormalizzata,
                        'piatto' => $riga->piatto,
                        'frutta' => $riga->frutta,
                        'note' => $riga->note,
                        'created_at' => $riga->created_at,
                        'updated_at' => $riga->updated_at,
                    ];
                }
            }
        }

        Schema::dropIfExists('pasti');

        Schema::create('pasti', function (Blueprint $table) {
            $table->id();
            $table->date('data')->unique();
            $table->string('piatto');
            $table->string('frutta');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        if ($pastiUnici !== []) {
            foreach (array_chunk(array_values($pastiUnici), 100) as $chunk) {
                DB::table('pasti')->insert($chunk);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasti');

        Schema::create('pasti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bambino_id')->constrained('bambinos')->cascadeOnDelete();
            $table->date('data');
            $table->string('piatto');
            $table->string('frutta');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['bambino_id', 'data']);
            $table->index('data', 'pasti_data_idx');
        });
    }
};
