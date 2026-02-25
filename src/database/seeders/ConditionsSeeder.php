<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Condition;

class ConditionsSeeder extends Seeder
{
    public function run()
    {
        $names = ['新品', '未使用に近い', '目立った傷や汚れなし', 'やや傷や汚れあり', '傷や汚れあり'];

        foreach ($names as $name) {
            Condition::firstOrCreate(['name' => $name]);
        }
    }
}