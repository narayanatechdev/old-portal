<?php
// database/seeders/PageSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run()
    {
        DB::table('pages')->insert([
            'slug' => 'conference-admissions-policy',
            'title' => 'Conference Admissions Policy',
            'content' => '<p>This page outlines the admissions policy for the conference.</p>',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
