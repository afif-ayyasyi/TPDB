<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeploySeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GameSeeder::class,
            TopupPackageSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}