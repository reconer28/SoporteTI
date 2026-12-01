<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => ['Administrador', 'admin@soporte.test'], 'user' => ['Estudiante', 'usuario@soporte.test']] as $role => [$name, $email]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->password = 'Practica2026!';
            $user->role = $role;
            $user->save();
        }
    }
}
