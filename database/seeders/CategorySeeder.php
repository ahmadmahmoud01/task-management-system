<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create(['name' => 'Developement', 'color' => 'red']);
        Category::create(['name' => 'Accounting', 'color' => 'blue']);
    }
}
