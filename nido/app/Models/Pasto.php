<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['data', 'piatto', 'frutta', 'note'])]
class Pasto extends Model
{
    /**
     * Nome della tabella associata al modello.
     *
     * @var string
     */
    protected $table = 'pasti';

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
}
