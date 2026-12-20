<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $this->call([
            CustomLivingSeeder::class,
            KontenAwalSeeder::class,
        ]);
=======
        $this->call(CustomLivingSeeder::class);
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
    }
}