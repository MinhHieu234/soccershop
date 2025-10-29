<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Size; 

class SizeSeeder extends Seeder
{
    public function run()
    {
        $sizes = ['38', '39', '40', '41', '42', '43', '44'];
        foreach ($sizes as $s) {
            Size::firstOrCreate(['name' => $s]);
        }
    }
}