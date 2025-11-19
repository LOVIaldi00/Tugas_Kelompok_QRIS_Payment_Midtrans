<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\stokBarang;
use Illuminate\Support\Facades\DB;

class stokBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('stokBarang')->insert([  
        //     [
        //         'namaBarang' => 'Pensil',
        //         'kodeBarang' => 'P001',
        //         'hargaBarang' => 5000.00,
        //         'supplier' => 'Toko Alat Tulis ABC',
        //         'created_at' => new \DateTime,
        //         'updated_at' => new \DateTime,
        //     ],
        //     [
        //         'namaBarang' => 'Buku Tulis',
        //         'kodeBarang' => 'B002',
        //         'hargaBarang' => 8000.00,
        //         'supplier' => 'Toko Buku XYZ',
        //         'created_at' => new \DateTime,
        //         'updated_at' => new \DateTime,
        //     ],
        //     [
        //         'namaBarang' => 'Penghapus',
        //         'kodeBarang' => 'P003',
        //         'hargaBarang' => 2000.00,
        //         'supplier' => 'Toko Alat Tulis ABC',
        //         'created_at' => new \DateTime,
        //         'updated_at' => new \DateTime,
        //     ],
        //     [
        //         'namaBarang' => 'Spidol',
        //         'kodeBarang' => 'S004',
        //         'hargaBarang' => 7000.00,
        //         'supplier' => 'Toko Alat Tulis DEF',
        //         'created_at' => new \DateTime,
        //         'updated_at' => new \DateTime,
        //     ],
        //     [
        //         'namaBarang' => 'Penggaris',
        //         'kodeBarang' => 'G005',
        //         'hargaBarang' => 3000.00,
        //         'supplier' => 'Toko Alat Tulis GHI',
        //         'created_at' => new \DateTime,
        //         'updated_at' => new \DateTime,
        //     ],
        // ]);
        $stb = new stokBarang();
        $stb->namaBarang = 'Stapler';
        $stb->kodeBarang = 'S006';
        $stb->hargaBarang = 15000.00;
        $stb->supplier = 'Toko Alat Tulis JKL';
        $stb->created_at = new \DateTime();
        $stb->updated_at = new \DateTime();
        $stb->save();
    }
}
