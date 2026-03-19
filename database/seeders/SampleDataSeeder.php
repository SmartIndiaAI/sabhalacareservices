<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample blogs
        Blog::create([
            'title' => 'Welcome to Sabha La Care Services',
            'slug' => 'welcome-to-sabha-la-care-services',
            'content' => '<p>Welcome to Sabha La Care Services! We are dedicated to providing exceptional care and support services to our community. Our mission is to enhance the quality of life for individuals and families through compassionate, professional care solutions.</p><p>At Sabha La Care Services, we understand that every person has unique needs and preferences. That\'s why we offer personalized care plans tailored to meet individual requirements, whether it\'s home care, companionship, or specialized medical assistance.</p>',
            'image' => null,
            'is_published' => true,
            'published_at' => now(),
        ]);

        Blog::create([
            'title' => 'The Importance of Quality Home Care',
            'slug' => 'importance-of-quality-home-care',
            'content' => '<p>Home care services play a crucial role in maintaining independence and dignity for seniors and individuals with disabilities. Quality home care allows people to remain in their familiar environment while receiving the support they need.</p><p>Our experienced caregivers provide a wide range of services including personal care, medication management, meal preparation, light housekeeping, and companionship. We prioritize safety, respect, and building meaningful relationships with our clients.</p>',
            'image' => null,
            'is_published' => true,
            'published_at' => now(),
        ]);

        Blog::create([
            'title' => 'Understanding Elder Care Needs',
            'slug' => 'understanding-elder-care-needs',
            'content' => '<p>As our loved ones age, their care needs may change significantly. Understanding these changing needs is essential for providing appropriate support and ensuring their well-being.</p><p>Common elder care needs include assistance with daily activities, health monitoring, social engagement, and emotional support. Our team works closely with families to assess individual needs and develop comprehensive care plans that promote health, safety, and quality of life.</p>',
            'image' => null,
            'is_published' => true,
            'published_at' => now(),
        ]);

        // Create sample products
        Product::create([
            'name' => 'Personal Care Package',
            'slug' => 'personal-care-package',
            'description' => 'Comprehensive personal care services including bathing, dressing, grooming, and toileting assistance.',
            'price' => 150.00,
            'image' => null,
            'category' => 'Personal Care',
            'stock' => 100,
            'options' => ['Daily Care', 'Weekly Care', 'Monthly Care'],
        ]);

        Product::create([
            'name' => 'Companionship Services',
            'slug' => 'companionship-services',
            'description' => 'Friendly companionship to reduce loneliness and provide social interaction and engagement.',
            'price' => 75.00,
            'image' => null,
            'category' => 'Companionship',
            'stock' => 100,
            'options' => ['Hourly Visits', 'Daily Visits', 'Weekend Support'],
        ]);

        Product::create([
            'name' => 'Medication Management',
            'slug' => 'medication-management',
            'description' => 'Professional medication management and administration services to ensure proper dosage and timing.',
            'price' => 50.00,
            'image' => null,
            'category' => 'Health Care',
            'stock' => 100,
            'options' => ['Daily Management', 'Weekly Check-ins', 'Emergency Support'],
        ]);

        Product::create([
            'name' => 'Light Housekeeping',
            'slug' => 'light-housekeeping',
            'description' => 'Light housekeeping services including cleaning, laundry, and meal preparation assistance.',
            'price' => 60.00,
            'image' => null,
            'category' => 'Housekeeping',
            'stock' => 100,
            'options' => ['Basic Cleaning', 'Laundry Service', 'Meal Prep'],
        ]);

        Product::create([
            'name' => 'Transportation Services',
            'slug' => 'transportation-services',
            'description' => 'Safe and reliable transportation to medical appointments, shopping, and social activities.',
            'price' => 40.00,
            'image' => null,
            'category' => 'Transportation',
            'stock' => 100,
            'options' => ['Medical Appointments', 'Shopping Trips', 'Social Outings'],
        ]);
    }
}