<?php

namespace Database\Seeders;

use App\Models\Corps;
use Illuminate\Database\Seeder;

class CorpsSeeder extends Seeder
{
    public function run(): void
    {
        $corps = [
            ['nom' => 'Civil', 'slug' => 'civil', 'ordre' => 1],
            ['nom' => 'Corps habillé', 'slug' => 'corps-habille', 'ordre' => 2],
        ];

        foreach ($corps as $c) {
            Corps::updateOrCreate(['slug' => $c['slug']], $c);
        }
    }
}