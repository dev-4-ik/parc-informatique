<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{Materiel, Ordinateur, Ecran, Imprimante};

class MaterielSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ordinateur Dell
        $ordi = Materiel::create([
            'numero_serie'     => 'PC-2024-001',
            'type'             => 'ordinateur',
            'marque'           => 'Dell',
            'date_achat'       => '2024-01-15',
            'prix_achat'       => 85000,
            'lieu_affectation' => 'Salle 10',
        ]);
        $ordi->ordinateur()->create([
            'ram'        => '16 GB',
            'processeur' => 'Intel Core i7',
            'cadence'    => '3.6 GHz',
            'disque_dur' => '512 GB SSD',
        ]);

        // Ecran Samsung
        $ecran = Materiel::create([
            'numero_serie'     => 'EC-2024-001',
            'type'             => 'ecran',
            'marque'           => 'Samsung',
            'date_achat'       => '2024-01-15',
            'prix_achat'       => 25000,
            'lieu_affectation' => 'Salle 10',
        ]);
        $ecran->ecran()->create(['taille' => '24 pouces', 'type' => 'IPS']);

        // Imprimante HP
        $imp = Materiel::create([
            'numero_serie'     => 'IMP-2024-001',
            'type'             => 'imprimante',
            'marque'           => 'HP',
            'date_achat'       => '2024-02-01',
            'prix_achat'       => 35000,
            'lieu_affectation' => 'Bureau 5',
        ]);
        $imp->imprimante()->create([
            'couleur'       => false,
            'type'          => 'laser',
            'pages_par_min' => 25,
        ]);
    }

}
