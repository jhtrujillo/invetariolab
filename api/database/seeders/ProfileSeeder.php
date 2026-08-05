<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Profile;
use App\Models\Module;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $labModule = Module::where('name', 'Inventario de Laboratorio')->first();

        if ($labModule) {
            $jefe = Profile::firstOrCreate(
                ['keyname' => 'jefe_laboratorio'],
                ['name' => 'Jefe de Laboratorio']
            );
            $jefe->modules()->syncWithoutDetaching([$labModule->id]);

            $auxiliar = Profile::firstOrCreate(
                ['keyname' => 'auxiliar_laboratorio'],
                ['name' => 'Auxiliar de Laboratorio']
            );
            $auxiliar->modules()->syncWithoutDetaching([$labModule->id]);
        }
    }
}
