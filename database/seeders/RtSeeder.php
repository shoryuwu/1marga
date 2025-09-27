<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rt;

class RtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            'rw_code' => '001',
            'num_households' => 50,
            'num_population' => 400,
            'num_male' => 200,
            'num_female' => 200,
        ];

        $ketua = [
            'ketua_rt_name' => 'Ketua RT',
            'ketua_rt_phone' => '0812-0000-0000',
        ];

        for ($i = 1; $i <= 32; $i++) {
            Rt::updateOrCreate(
                ['rt_code' => sprintf('%03d', $i)],
                array_merge($defaults, $ketua, [
                    'name' => 'RT ' . sprintf('%03d', $i),
                    'latitude' => -1.2379 + ($i * 0.001),
                    'longitude' => 116.8289 + ($i * 0.001),
                ])
            );
        }
    }
}
