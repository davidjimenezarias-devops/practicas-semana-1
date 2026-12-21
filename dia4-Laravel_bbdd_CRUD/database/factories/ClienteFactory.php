<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /**¿Qué hace fake('es_ES')? Llama a la librería Faker configurada con localización
         * de España (es_ES) para que invente nombres, apellidos, formatos de teléfono españoles
         *  y nombres de empresas realistas en lugar de texto aleatorio sin sentido. */
        return [
            'nombre'   => fake('es_ES')->name(), //
            'email'    => fake()->unique()->safeEmail(),
            'telefono' => fake('es_ES')->phoneNumber(),
            'empresa'  => fake('es_ES')->company(),
        ];
    }
}
