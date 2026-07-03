<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ProviderProfile;
use App\Models\Gig;
use App\Services\RankingService;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $ranking = app(RankingService::class);

        $providers = [
            // [name, phone, email, region, district, jobs, rating, response, bio, category_slug, gig_title, price]
            ['Neema Joseph',      '+255712100001', 'neema@demo.com',    'Mbeya',        'Mbeya CBD', 32, 4.8, 92, 'Professional logo & brand designer with 5 years experience.', 'graphic-design',   'Professional Logo & Brand Identity Design', 80000],
            ['Baraka Mwangi',     '+255712100002', 'baraka@demo.com',   'Dar es Salaam','Ilala',     18, 4.6, 78, 'Social media expert for Tanzanian SMEs.', 'social-media',     'Social Media Management (1 Month)', 55000],
            ['Zawadi Kimaro',     '+255712100003', 'zawadi@demo.com',   'Mbeya',        'Mbeya CBD',  5, 4.9, 65, 'New freelancer specialising in creative posters.', 'graphic-design',   'Eye-catching Poster & Flyer Design', 45000],
            ['Ahmed Salim',       '+255712100004', 'ahmed@demo.com',    'Zanzibar',     'Mjini',     48, 4.7, 95, 'Full-stack web developer — Laravel & Flutter specialist.', 'web-development',  'Custom Laravel Web Application', 250000],
            ['Grace Mushi',       '+255712100005', 'grace@demo.com',    'Arusha',       'Arusha CBD',22, 4.5, 88, 'English content writer for blogs and businesses.', 'content-writing',  'SEO Blog Post Writing (1000 words)', 25000],
            ['Juma Hassan',       '+255712100006', 'juma@demo.com',     'Dar es Salaam','Kinondoni', 41, 4.4, 70, 'YouTube video editor with Tanzanian market focus.', 'video-editing',    'Professional YouTube Video Editing', 60000],
            ['Fatuma Ally',       '+255712100007', 'fatuma@demo.com',   'Dodoma',       'Dodoma CBD', 9, 4.2, 80, 'Data entry specialist — Excel & Google Sheets.', 'data-entry',       'Accurate Data Entry & Spreadsheet Work', 20000],
            ['Peter Maganga',     '+255712100008', 'peter@demo.com',    'Mwanza',       'Nyamagana', 60, 4.9, 98, 'Senior mobile developer — Flutter & React Native.', 'mobile-apps',      'Flutter Mobile App Development', 400000],
            ['Sarah Mwalimu',     '+255712100009', 'sarah@demo.com',    'Kilimanjaro',  'Moshi',     14, 4.3, 75, 'Portrait and product photographer based in Moshi.', 'photography',      'Professional Photography & Editing', 70000],
            ['Daniel Mbeki',      '+255712100010', 'daniel@demo.com',   'Mbeya',        'Rungwe',    27, 4.6, 85, 'WordPress and e-commerce specialist.', 'web-development',  'WordPress Website Setup & Design', 120000],
            ['Amina Rashid',      '+255712100011', 'amina@demo.com',    'Dar es Salaam','Temeke',    35, 4.8, 91, 'Instagram and Facebook growth expert.', 'social-media',     'Instagram Growth Strategy & Management', 65000],
            ['Frank Omondi',      '+255712100012', 'frank@demo.com',    'Tanga',        'Tanga CBD', 12, 4.1, 60, 'Video content creator for social platforms.', 'video-editing',    'Short-Form Video Editing (Reels/TikTok)', 40000],
            ['Rehema Chande',     '+255712100013', 'rehema@demo.com',   'Morogoro',     'Morogoro',   7, 3.9, 55, 'Swahili content writer and translator.', 'content-writing',  'Swahili Content Writing & Translation', 18000],
            ['Moses Kilonzo',     '+255712100014', 'moses@demo.com',    'Arusha',       'Arusha CBD',50, 4.9, 97, 'Full-stack developer — 8 years experience.', 'web-development',  'Custom Web Application Development', 300000],
            ['Lilian Tembo',      '+255712100015', 'lilian@demo.com',   'Mbeya',        'Mbeya CBD', 20, 4.5, 82, 'Brand identity & graphic design for startups.', 'graphic-design',   'Complete Brand Identity Package', 100000],
        ];

        $categoryIds = \App\Models\Category::pluck('id', 'slug');

        foreach ($providers as $i => [$name, $phone, $email, $region, $district, $jobs, $rating, $response, $bio, $slug, $gigTitle, $price]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name'        => $name,
                    'phone'       => $phone,
                    'password'    => Hash::make('demo1234'),
                    'role'        => 'provider',
                    'region'      => $region,
                    'district'    => $district,
                    'is_active'   => true,
                    'is_verified' => true,
                ]
            );

            $profile = ProviderProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bio'           => $bio,
                    'completed_jobs'=> $jobs,
                    'avg_rating'    => $rating,
                    'response_rate' => $response,
                ]
            );

            if ($categoryIds->has($slug)) {
                Gig::updateOrCreate(
                    ['provider_id' => $profile->id, 'category_id' => $categoryIds[$slug]],
                    ['title' => $gigTitle, 'description' => $bio . ' Contact me for a free consultation.', 'price' => $price, 'status' => 'active']
                );
            }

            $ranking->recompute($profile->fresh());
        }

        $this->command->info('✓ 15 demo providers seeded with scores computed.');
    }
}
