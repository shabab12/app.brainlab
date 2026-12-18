<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $staticPages = json_decode(File::get(base_path('/database/static_pages/static_pages.json')));

        foreach ($staticPages as $staticPage) {
            DB::table('static_pages')->insert([
                'type' => $staticPage->type,
                'name' => $staticPage->name,
                'title' => $staticPage->title,
                'attributes' => $staticPage->attributes,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
