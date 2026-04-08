<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data =[
            ['nis'=>'123',
            'nama_siswa'=>'vita',
            'kelas_id'=>1, 
            'password'=>bcrypt('123')
        ],
            ['nis'=>'1234',
            'nama_siswa'=>'marizka',
            'kelas_id'=>2,
            'password'=>bcrypt('1234')

            ]
        ];
        foreach($data as $siswa){
            Siswa::create($siswa);
        }

    }
}
