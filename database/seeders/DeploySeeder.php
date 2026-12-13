<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\TopupPackage;
use Illuminate\Database\Seeder;

class DeploySeeder extends Seeder
{
    public function run(): void
    {
        // Katalog hanya diisi saat database masih kosong,
        // supaya perubahan dari halaman admin tidak tertimpa.
        if (Game::count() === 0) {
            $this->call(TopupPackageSeeder::class);
            TopupPackage::query()->update(['stock' => 100]);
        }

        $this->call(AdminUserSeeder::class);
    }
}
