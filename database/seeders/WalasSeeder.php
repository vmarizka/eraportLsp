<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Walas;


class WalasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data=[
            ['nig'=>'321',
            'nama_walas'=>'Arief Yunianto',
            'kelas_id'=>1,
            'password'=>bcrypt('321')
        ],
        [
            'nig'=>'4321',
            'nama_walas'=>'Alfi Rahman Hakim',
            'Kelas_id'=> 2,
            'password'=>bcrypt('4321')
        ],
        ];

        foreach ($data as $walas){
            Walas::create($walas);
        }
    }
}
