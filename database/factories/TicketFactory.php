<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        // Textos forzados en español
        $titulos = [
            'Falla con el internet',
            'La computadora no enciende',
            'Error al iniciar sesión',
            'Impresora atascada',
            'Lentitud en el sistema'
        ];

        $descripciones = [
            'El equipo no tiene conexión a la red desde esta mañana.',
            'Presiono el botón de encendido y la pantalla se queda negra.',
            'No me acepta la contraseña en el portal.',
            'La impresora marca error de papel.',
            'El sistema operativo tarda mucho en abrir los programas.'
        ];

        return [
            'user_id' => User::factory(),
            'title' => $this->faker->randomElement($titulos),
            'description' => $this->faker->randomElement($descripciones),
            'status' => $this->faker->randomElement(['open', 'in_progress', 'resolved']),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'attachment' => null,
        ];
    }
}