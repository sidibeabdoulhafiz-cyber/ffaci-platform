<?php

namespace Database\Seeders;

use App\Models\Pays;
use Illuminate\Database\Seeder;

class PaysSeeder extends Seeder
{
    public function run(): void
    {
        $pays = [
            ['nom' => 'Côte d\'Ivoire', 'code_iso' => 'CI', 'indicatif_telephone' => '+225'],
            ['nom' => 'France', 'code_iso' => 'FR', 'indicatif_telephone' => '+33'],
            ['nom' => 'Sénégal', 'code_iso' => 'SN', 'indicatif_telephone' => '+221'],
            ['nom' => 'Mali', 'code_iso' => 'ML', 'indicatif_telephone' => '+223'],
            ['nom' => 'Burkina Faso', 'code_iso' => 'BF', 'indicatif_telephone' => '+226'],
            ['nom' => 'Guinée', 'code_iso' => 'GN', 'indicatif_telephone' => '+224'],
            ['nom' => 'Ghana', 'code_iso' => 'GH', 'indicatif_telephone' => '+233'],
            ['nom' => 'Togo', 'code_iso' => 'TG', 'indicatif_telephone' => '+228'],
            ['nom' => 'Bénin', 'code_iso' => 'BJ', 'indicatif_telephone' => '+229'],
            ['nom' => 'Niger', 'code_iso' => 'NE', 'indicatif_telephone' => '+227'],
            ['nom' => 'Nigeria', 'code_iso' => 'NG', 'indicatif_telephone' => '+234'],
            ['nom' => 'Cameroun', 'code_iso' => 'CM', 'indicatif_telephone' => '+237'],
            ['nom' => 'Maroc', 'code_iso' => 'MA', 'indicatif_telephone' => '+212'],
            ['nom' => 'États-Unis', 'code_iso' => 'US', 'indicatif_telephone' => '+1'],
            ['nom' => 'Belgique', 'code_iso' => 'BE', 'indicatif_telephone' => '+32'],
            ['nom' => 'Canada', 'code_iso' => 'CA', 'indicatif_telephone' => '+1'],
            ['nom' => 'Liban', 'code_iso' => 'LB', 'indicatif_telephone' => '+961'],
        ];

        foreach ($pays as $p) {
            Pays::updateOrCreate(['code_iso' => $p['code_iso']], $p);
        }
    }
}