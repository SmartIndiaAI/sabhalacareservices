<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            [
                'title' => '5 Steps to Creating a Drought-Tolerant Garden',
                'content' => '<p>Creating a drought-tolerant garden is not just about saving water; it\'s about building a resilient ecosystem that thrives in your local climate. Here are five essential steps to get started...</p><h3>1. Choose Native Plants</h3><p>Native plants are already adapted to your local rainfall patterns and soil types. They require far less intervention than exotic species.</p><h3>2. Improve Soil Health</h3><p>Healthy soil acts as a sponge. Adding organic compost increases the water-holding capacity of your garden beds.</p>',
                'image' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=1000&auto=format&fit=crop',
                'is_published' => true,
            ],
            [
                'title' => 'The Ultimate Guide to Balcony Vegetable Gardening',
                'content' => '<p>Don\'t let a small space stop you from growing your own food! Vertical gardening and smart pot selection can turn even the tiniest balcony into a productive farm...</p><h3>Container Selection</h3><p>Choose pots with good drainage. Terracotta is breathable but dries out fast; plastic retains moisture longer.</p><h3>Sunlight Requirements</h3><p>Most vegetables need at least 6 hours of direct sunlight. Position your greens accordingly.</p>',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=1000&auto=format&fit=crop',
                'is_published' => true,
            ],
            [
                'title' => 'Sustainable Landscaping for Modern Businesses',
                'content' => '<p>Companies are now realizing that green spaces aren\'t just "nice to have"—they are critical for employee wellness and brand identity. Sustainable landscaping reduces heat island effects and manages stormwater runoff...</p>',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1000&auto=format&fit=crop',
                'is_published' => true,
            ],
            [
                'title' => 'Winter Care for Your Tropical Plants',
                'content' => '<p>As temperatures drop, your tropical plants need extra care. Reducing watering and increasing humidity are key to helping them survive the colder months indoors...</p>',
                'image' => 'https://images.unsplash.com/photo-1545241047-6083a3684587?q=80&w=1000&auto=format&fit=crop',
                'is_published' => true,
            ],
            [
                'title' => 'Why Indigenous Biodiversity Matters in Urban Areas',
                'content' => '<p>Urban areas are often biological deserts. By planting indigenous species, we create corridors for birds, bees, and butterflies, restoring the natural balance of our cities...</p>',
                'image' => 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?q=80&w=1000&auto=format&fit=crop',
                'is_published' => true,
            ],
        ];

        foreach ($blogs as $blogData) {
            Blog::create(array_merge($blogData, [
                'slug' => Str::slug($blogData['title']),
                'published_at' => now(),
            ]));
        }
    }
}
