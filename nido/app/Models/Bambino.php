<?php

namespace App\Models;

use App\Support\CalcoloAgevolazioniToscana;
use Database\Factories\BambinoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nome',
    'cognome',
    'data_di_nascita',
    'luogo_di_nascita',
    'codice_fiscale',
    'frequenza',
    'retta_mensile',
    'nome_padre',
    'nome_madre',
    'telefono_padre',
    'telefono_madre',
    'email_genitori',
    'isee_valore',
    'isee_protocollo',
    'isee_scadenza',
    'nidi_gratis_toscana',
])]
#[Hidden([
    'famiglia_password',
    'famiglia_risposta_segreta',
])]
class Bambino extends Model
{
    /** @use HasFactory<BambinoFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_di_nascita' => 'date',
            'retta_mensile' => 'decimal:2',
            'isee_valore' => 'decimal:2',
            'isee_scadenza' => 'date',
            'nidi_gratis_toscana' => 'boolean',
            'famiglia_attivata_at' => 'datetime',
        ];
    }

    /**
     * Indica se la famiglia ha già completato il primo accesso scegliendo una password.
     */
    public function haAccessoFamigliaAttivo(): bool
    {
        return ! empty($this->famiglia_password);
    }

    /**
     * Calcola le agevolazioni INPS + Regione Toscana ("Nidi Gratis") per il bambino.
     *
     * @return array<string, mixed>
     */
    public function agevolazioniToscana(?float $importoRettaMensile = null): array
    {
        return CalcoloAgevolazioniToscana::calcola($this, $importoRettaMensile);
    }

    /**
     * Restituisce la retta mensile del bambino (personalizzata se impostata,
     * altrimenti tariffa standard in base alla frequenza):
     * - tempo_corto (solo mattina): 550,00 €
     * - tempo_lungo (mattina e pomeriggio): 660,00 €
     */
    public function rettaMensileStandard(): float
    {
        if ($this->retta_mensile !== null) {
            return (float) $this->retta_mensile;
        }

        return $this->rettaMensilePredefinita();
    }

    /**
     * Restituisce la tariffa mensile predefinita in base alla frequenza scelta.
     */
    public function rettaMensilePredefinita(): float
    {
        return $this->frequenza === 'tempo_corto' ? 550.00 : 660.00;
    }

    /**
     * Restituisce l'etichetta leggibile della frequenza.
     */
    public function etichettaFrequenza(): string
    {
        return $this->frequenza === 'tempo_corto'
            ? 'Tempo Corto (solo mattina)'
            : 'Tempo Lungo (mattina e pomeriggio)';
    }

    /**
     * Storico presenze e assenze del bambino.
     *
     * @return HasMany<Presenza, $this>
     */
    public function presenze(): HasMany
    {
        return $this->hasMany(Presenza::class);
    }

    /**
     * Storico sonno e riposini del bambino.
     *
     * @return HasMany<Sonno, $this>
     */
    public function sonni(): HasMany
    {
        return $this->hasMany(Sonno::class);
    }

    /**
     * Storico pagamenti della retta del bambino.
     *
     * @return HasMany<Pagamento, $this>
     */
    public function pagamenti(): HasMany
    {
        return $this->hasMany(Pagamento::class);
    }

    /**
     * Normalizza automaticamente il codice fiscale in maiuscolo per query indicizzate veloci.
     *
     * @return Attribute<?string, ?string>
     */
    protected function codiceFiscale(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null && trim($value) !== ''
                ? strtoupper(trim($value))
                : null,
        );
    }

    /**
     * Calcola dinamicamente l'età espressa in anni, mesi e giorni rispetto alla data odierna.
     *
     * @return Attribute<string, never>
     */
    protected function etaDettagliata(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (! $this->data_di_nascita) {
                    return '';
                }

                $diff = $this->data_di_nascita->startOfDay()->diff(now()->startOfDay());

                $anniLabel = $diff->y === 1 ? '1 anno' : "{$diff->y} anni";
                $mesiLabel = $diff->m === 1 ? '1 mese' : "{$diff->m} mesi";
                $giorniLabel = $diff->d === 1 ? '1 giorno' : "{$diff->d} giorni";

                return "{$anniLabel} {$mesiLabel} e {$giorniLabel}";
            }
        );
    }
}
