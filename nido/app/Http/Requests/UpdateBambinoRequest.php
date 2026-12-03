<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBambinoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalizza il codice fiscale prima della validazione.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('codice_fiscale')) {
            $this->merge([
                'codice_fiscale' => strtoupper(trim((string) $this->input('codice_fiscale'))),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'cognome' => ['required', 'string', 'max:255'],
            'data_di_nascita' => ['required', 'date', 'before_or_equal:today'],
            'luogo_di_nascita' => ['required', 'string', 'max:255'],
            'codice_fiscale' => ['nullable', 'string', 'max:255'],
            'frequenza' => ['sometimes', 'string', Rule::in(['tempo_corto', 'tempo_lungo'])],
            'retta_mensile' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'nome_padre' => ['nullable', 'string', 'max:255'],
            'nome_madre' => ['nullable', 'string', 'max:255'],
            'telefono_padre' => ['nullable', 'string', 'max:50'],
            'telefono_madre' => ['nullable', 'string', 'max:50'],
            'email_genitori' => ['nullable', 'email', 'max:255'],
            'isee_valore' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'isee_protocollo' => ['nullable', 'string', 'max:100'],
            'isee_scadenza' => ['nullable', 'date'],
        ];
    }

    /**
     * Messaggi di errore personalizzati in italiano.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'Il nome del bambino è obbligatorio.',
            'cognome.required' => 'Il cognome del bambino è obbligatorio.',
            'data_di_nascita.required' => 'La data di nascita è obbligatoria.',
            'data_di_nascita.date' => 'Inserisci una data di nascita valida.',
            'data_di_nascita.before_or_equal' => 'La data di nascita non può essere nel futuro.',
            'luogo_di_nascita.required' => 'Il luogo di nascita è obbligatorio.',
        ];
    }
}
