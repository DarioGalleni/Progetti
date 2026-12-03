<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['bambino_id', 'data', 'stato'])]
class Presenza extends Model
{
    /**
     * Nome della tabella associata al modello.
     *
     * @var string
     */
    protected $table = 'presenze';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'date',
        ];
    }

    /**
     * Bambino associato alla registrazione di presenza/assenza.
     *
     * @return BelongsTo<Bambino, $this>
     */
    public function bambino(): BelongsTo
    {
        return $this->belongsTo(Bambino::class);
    }
}
