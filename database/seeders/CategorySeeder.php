<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Web Development',       'slug' => 'web-development',  'icon' => 'ti-code'],
            ['name' => 'Graphic Design',         'slug' => 'graphic-design',   'icon' => 'ti-palette'],
            ['name' => 'Content Writing',        'slug' => 'content-writing',  'icon' => 'ti-pencil'],
            ['name' => 'Social Media',           'slug' => 'social-media',     'icon' => 'ti-brand-instagram'],
            ['name' => 'Video Editing',          'slug' => 'video-editing',    'icon' => 'ti-video'],
            ['name' => 'Data Entry',             'slug' => 'data-entry',       'icon' => 'ti-table'],
            ['name' => 'Mobile App Development', 'slug' => 'mobile-apps',      'icon' => 'ti-device-mobile'],
            ['name' => 'Photography & Editing',  'slug' => 'photography',      'icon' => 'ti-camera'],
        ];
        foreach ($categories as $c) {
            DB::table('categories')->updateOrInsert(['slug' => $c['slug']], array_merge($c, ['is_active' => true]));
        }
    }
}
