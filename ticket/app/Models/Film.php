<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'titolo',
        'descrizione',
        'genere',
        'durata',
        'regista',
        'anno',
        'locandina',
        'voto',
        'attivo',
    ];

    protected $casts = [
        'attivo' => 'boolean',
        'voto'   => 'float',
        'durata' => 'integer',
    ];

    public function screenings()
    {
        return $this->hasMany(Screening::class, 'film_id');
    }

    public function getDurataFormattataAttribute(): string
    {
        $ore     = intdiv($this->durata, 60);
        $minuti  = $this->durata % 60;
        return $ore > 0 ? "{$ore}h {$minuti}min" : "{$minuti}min";
    }

    public function getLocandinaUrlAttribute(): ?string
    {
        if ($this->locandina) {
            return Storage::disk(config('filesystems.default'))->url($this->locandina);
        }
        return null;
    }
}
