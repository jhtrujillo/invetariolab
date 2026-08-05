<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Module;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $labModule = Module::firstOrCreate([
            'name' => 'Inventario de Laboratorio',
            'relative_ur' => '/laboratorio/inventario'
        ], [
            'description' => 'Gestión de reactivos, consumibles, alertas y movimientos.'
        ]);

        $adminModule = Module::firstOrCreate([
            'name' => 'Administración de Plataforma',
            'relative_ur' => '/admin'
        ], [
            'description' => 'Gestión de usuarios, perfiles y proyectos.'
        ]);

        $adminProfile = Profile::firstOrCreate([
            'keyname' => 'admin_maestro'
        ], [
            'name' => 'Administrador Maestro'
        ]);

        // Assign both modules to admin profile
        $adminProfile->modules()->syncWithoutDetaching([$labModule->id, $adminModule->id]);

        // Find or create admin user
        $adminUser = User::firstOrCreate([
            'email' => 'jhtrujillo@cenicana.org'
        ], [
            'name' => 'J. H. Trujillo',
            'password' => Hash::make('password') // Set a default password if creating
        ]);

        // Assign admin profile to user
        $adminUser->profiles()->syncWithoutDetaching([$adminProfile->id]);
    }
}
