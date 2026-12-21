<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pakaian',
            'Bedcover',
            'Karpet',
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['nama' => $category],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}