<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa;
use DateTime;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Ini harus memerlukan  Model 
        // DB::table('siswa')->insert([
            
            
        //         'nama' => 'Budi',
        //         'prodi' => 'TI',
        //         'semeter' => 1,
        //         'created_at' => new DateTime(),
        //         'updated_at' => new DateTime(),
        // ]);
        // DB::table('siswa')->insert([
            
            
        //         'nama' => 'Siti',
        //         'prodi' => 'SI',
        //         'semeter' => 2,
        //         'created_at' => new DateTime(),
        //         'updated_at' => new DateTime(),
        // ]);
        // ini menggunakan class model
        $mhs = new Siswa();
        $mhs->nama = 'Aqua';
        $mhs->prodi = 'Teknik Elektro';
        $mhs->semeter = 2;
        $mhs->created_at = new DateTime();
        $mhs->updated_at = new DateTime();
        $mhs->save();
    
    }
}
