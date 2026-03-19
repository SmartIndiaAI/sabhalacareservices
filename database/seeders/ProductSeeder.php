<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Indoor Air Purifier Bundle',
                'slug' => Str::slug('Indoor Air Purifier Bundle'),
                'description' => 'A curated selection of indoor plants known for their air-purifying qualities. Perfect for home offices and living rooms.',
                'price' => 2499.00,
                'image' => 'https://images.unsplash.com/photo-1596547609652-9fc5cc31f24d?q=80&w=1200&auto=format&fit=crop',
                'category' => 'Indoor Packages',
                'stock' => 50,
            ],
            [
                'name' => 'Balcony Garden Starter',
                'slug' => Str::slug('Balcony Garden Starter'),
                'description' => 'Everything you need to transform a bare balcony into a lush garden retreat. Includes fragrant and flowering plants.',
                'price' => 4999.00,
                'image' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4ce11?q=80&w=1200&auto=format&fit=crop',
                'category' => 'Outdoor Packages',
                'stock' => 30,
            ],
            [
                'name' => 'Aromatic Herb Collection',
                'slug' => Str::slug('Aromatic Herb Collection'),
                'description' => 'Start your own kitchen garden with this set of essential herbs: Basil, Mint, Coriander, and Thyme.',
                'price' => 1299.00,
                'image' => 'https://images.unsplash.com/photo-1592424001804-1f1911488bc6?q=80&w=1200&auto=format&fit=crop',
                'category' => 'Kitchen Garden',
                'stock' => 100,
            ],
            [
                'name' => 'Tropical Fern Mix',
                'slug' => Str::slug('Tropical Fern Mix'),
                'description' => 'Bring the rainforest indoors with this lush collection of easy-to-care-for ferns that thrive in low light.',
                'price' => 1849.00,
                'image' => 'https://images.unsplash.com/photo-1558904541-efa843a96f09?q=80&w=1200&auto=format&fit=crop',
                'category' => 'Indoor Packages',
                'stock' => 45,
            ],
            [
                'name' => 'Zero-Effort Succulent Grid',
                'slug' => Str::slug('Zero-Effort Succulent Grid'),
                'description' => 'A set of 6 low-maintenance succulents in minimalist ceramic pots. Perfect for busy plant parents.',
                'price' => 1599.00,
                'image' => 'https://images.unsplash.com/photo-1520302630591-fd1c66edc19d?q=80&w=1200&auto=format&fit=crop',
                'category' => '卓上 Plants',
                'stock' => 60,
            ],
            [
                'name' => 'Monstera Deliciosa (Large)',
                'slug' => Str::slug('Monstera Deliciosa Large'),
                'description' => 'The ultimate statement piece. A healthy, large-leafed Monstera that adds instant drama to any room.',
                'price' => 3499.00,
                'image' => 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?q=80&w=1200&auto=format&fit=crop',
                'category' => 'Indoor Packages',
                'stock' => 20,
            ],
            [
                'name' => 'Exotic Bonsai Juniper',
                'slug' => Str::slug('Exotic Bonsai Juniper'),
                'description' => 'A centuries-old Japanese tradition in your hands. This 8-year-old Juniper Bonsai is a living work of art.',
                'price' => 7999.00,
                'image' => 'https://images.unsplash.com/photo-1512428813833-df4dc144415a?q=80&w=1200&auto=format&fit=crop',
                'category' => 'Bonsai',
                'stock' => 5,
            ]
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
