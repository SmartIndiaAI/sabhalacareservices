<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'whatsapp_number' => '918880482000',
            'contact_email' => 'support@sabhalacareservices.com',
            'contact_phone' => '+91 88804 82000',
            'office_address' => '1504, 23rd Cross, 10th Main Road, Sahakar Nagar, Bangalore 560092',
            'facebook_url' => '#',
            'twitter_url' => '#',
            'instagram_url' => '#',
            'youtube_url' => '#',
            'meta_title_suffix' => 'Sabhala Care Services - Premium Garden Curators',
            'meta_description_default' => 'Building sustainable and beautiful green spaces. Sabhala Care Services creates customized garden experiences.',
            'meta_keywords_default' => 'garden, horticulture, landscape, plants, gardening, sabhala care services',
        ];

        foreach ($settings as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
