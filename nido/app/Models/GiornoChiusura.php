<?php

namespace App\Models;

use App\Support\CalendarioNido;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['data', 'motivo'])]
class GiornoChiusura extends Model
{
    protected $table = 'giorni_chiusura';

    protected static function booted(): void
    {
        static::saved(fn () => CalendarioNido::svuotaCacheChiusure());
        static::deleted(fn () => CalendarioNido::svuotaCacheChiusure());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'date',
        ];
    }
}
