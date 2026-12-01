<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CoreSystemSeeder::class,
        ]);

        if (class_exists(DemoCatalogSeeder::class)) {
            $this->call(DemoCatalogSeeder::class);
        }
    }
}
