<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostAddLookupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Sedan',
            'Hatchback',
            'SUV',
            'Electric',
            'Hybrid',
            'Commercial',
            'Trucks',
        ];

        foreach ($categories as $category) {
            DB::table('post_add_lookups')->insert([
                'make' => 'Make ' . Str::random(5),
                'model' => 'Model ' . Str::random(5),
                'variant' => 'Variant ' . Str::random(4),
                'category' => $category,
                'engine_capacity' => rand(800, 4000) . 'cc',
                'number_of_doors' => rand(2, 5),
                'transmission' => collect(['Manual', 'Automatic'])->random(),
                'engine_type' => collect(['Petrol', 'Diesel', 'Electric', 'Hybrid'])->random(),
                'assembly' => collect(['Local', 'Imported'])->random(),
                'seating_capacity' => rand(2, 8),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
