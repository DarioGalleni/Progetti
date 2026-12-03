<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['bambino_id', 'data', 'ore_mattina', 'ore_pomeriggio', 'note'])]
class Sonno extends Model
{
    /**
     * Nome della tabella associata al modello.
     *
     * @var string
     */
    protected $table = 'sonni';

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
     * Bambino a cui appartiene la registrazione del sonno.
     *
     * @return BelongsTo<Bambino, $this>
     */
    public function bambino(): BelongsTo
    {
        return $this->belongsTo(Bambino::class);
    }
}
