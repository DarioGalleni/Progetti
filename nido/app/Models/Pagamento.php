<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'bambino_id',
    'mese_riferimento',
    'titolo_mese',
    'importo',
    'data_pagamento',
    'metodo_pagamento',
    'note',
    'ricevuta_disponibile',
])]
class Pagamento extends Model
{
    protected $table = 'pagamenti';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_pagamento' => 'date',
            'importo' => 'decimal:2',
            'ricevuta_disponibile' => 'boolean',
        ];
    }

    /**
     * Restituisce il numero progressivo formattato della ricevuta.
     */
    public function numeroRicevuta(): string
    {
        $anno = $this->data_pagamento ? $this->data_pagamento->format('Y') : date('Y');

        return sprintf('RIC-%s/%04d', $anno, $this->id);
    }

    /**
     * @return BelongsTo<Bambino, $this>
     */
    public function bambino(): BelongsTo
    {
        return $this->belongsTo(Bambino::class);
    }
}
