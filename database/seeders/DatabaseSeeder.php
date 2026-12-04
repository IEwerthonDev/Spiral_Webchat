<?php

namespace Database\Seeders;

use App\Models\Mensagem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ana = User::firstOrCreate(['email' => 'ana@spiral.test'], ['name' => 'Ana', 'password' => Hash::make('password')]);
        $bruno = User::firstOrCreate(['email' => 'bruno@spiral.test'], ['name' => 'Bruno', 'password' => Hash::make('password')]);
        User::firstOrCreate(['email' => 'carla@spiral.test'], ['name' => 'Carla', 'password' => Hash::make('password')]);

        if (Mensagem::count() === 0) {
            foreach ([
                [$bruno, $ana, 'Fala, Ana! Já viu o chat funcionando com WebSockets?'],
                [$ana, $bruno, 'Vi sim, a mensagem chega na hora, sem dar refresh.'],
                [$bruno, $ana, 'Isso é o Laravel Echo escutando o canal privado.'],
            ] as [$de, $para, $texto]) {
                Mensagem::create(['de' => $de->id, 'para' => $para->id, 'conteudo' => $texto]);
            }
        }
    }
}
