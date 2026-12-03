<?php

namespace Database\Factories;

use App\Models\Bambino;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bambino>
 */
class BambinoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cognome = fake()->lastName();

        return [
            'nome' => fake()->firstName(),
            'cognome' => $cognome,
            'data_di_nascita' => fake()->dateTimeBetween('-3 years', '-3 months')->format('Y-m-d'),
            'luogo_di_nascita' => fake()->city(),
            'codice_fiscale' => strtoupper(fake()->unique()->bothify('??????##?##?###?')),
            'nome_padre' => fake()->firstNameMale().' '.$cognome,
            'nome_madre' => fake()->firstNameFemale().' '.fake()->lastName(),
            'telefono_padre' => fake()->numerify('+39 3## ### ####'),
            'telefono_madre' => fake()->numerify('+39 3## ### ####'),
            'email_genitori' => fake()->safeEmail(),
        ];
    }
}
