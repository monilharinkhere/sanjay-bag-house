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

        if (filter_var(env('SEED_DEMO_DATA', true), FILTER_VALIDATE_BOOLEAN) && class_exists(DemoCatalogSeeder::class)) {
            $this->call(DemoCatalogSeeder::class);
        }
    }
}
