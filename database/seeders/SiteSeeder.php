<?php

namespace Database\Seeders;

use App\Models\Site;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $sites = [
            ['code' => 'SITE-A', 'name' => 'Site A - Logistics Hub'],
            ['code' => 'SITE-B', 'name' => 'Site B - Manufacturing Plant'],
            ['code' => 'SITE-C', 'name' => 'Site C - Central Warehouse'],
        ];

        foreach ($sites as $site) {
            Site::updateOrCreate(['code' => $site['code']], $site);
        }
    }
}
