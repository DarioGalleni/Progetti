<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'screening_id',
        'numero_posto',
        'nome_cliente',
        'email_cliente',
        'codice_prenotazione',
    ];

    protected $casts = [
        'numero_posto' => 'integer',
    ];

    public function screening()
    {
        return $this->belongsTo(Screening::class, 'screening_id');
    }

    public static function generaCodice(): string
    {
        do {
            $codice = 'CIN-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
        } while (static::where('codice_prenotazione', $codice)->exists());

        return $codice;
    }

    public function getPostoLetteraAttribute(): string
    {
        $riga   = intdiv($this->numero_posto - 1, 10) + 1;
        $colonna = (($this->numero_posto - 1) % 10) + 1;
        return chr(64 + $riga) . $colonna;
    }
}
