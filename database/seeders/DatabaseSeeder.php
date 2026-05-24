<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear 3 categorías reales para soporte
        $c1 = Category::create(['name' => 'Internet / Red']);
        $c2 = Category::create(['name' => 'Software / Sistemas']);
        $c3 = Category::create(['name' => 'Hardware / Equipos']);

        // 2. Crear tu usuario principal
        $user = User::factory()->create([
            'name' => 'Julian Alberto Garcia Rodriguez',
            'email' => 'julian@example.com',
            'password' => bcrypt('password'), // La contraseña será 'password'
        ]);

        // 3. Crear 5 tickets de prueba (que ahora saldrán en español) y asignarles categorías
        Ticket::factory(5)->create([
            'user_id' => $user->id,
        ])->each(function ($ticket) use ($c1, $c2, $c3) {
            // Le asignamos 1 o 2 categorías al azar a cada ticket
            $categoriasAlAzar = collect([$c1->id, $c2->id, $c3->id])->random(rand(1, 2));
            $ticket->categories()->attach($categoriasAlAzar);
        });
    }
}