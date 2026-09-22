<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Screening extends Model
{
    use HasFactory;

    protected $fillable = [
        'film_id',
        'data_ora',
        'sala',
        'posti_totali',
    ];

    protected $casts = [
        'data_ora'     => 'datetime',
        'posti_totali' => 'integer',
    ];

    public function film()
    {
        return $this->belongsTo(Film::class, 'film_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'screening_id');
    }

    public function getPostiOccupatiAttribute(): array
    {
        return $this->reservations()->pluck('numero_posto')->toArray();
    }

    public function getPostiDisponibiliAttribute(): int
    {
        return $this->posti_totali - $this->reservations()->count();
    }
}
