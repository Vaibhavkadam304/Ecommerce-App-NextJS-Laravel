<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
       
        Product::create([
            'name'        => 'Aviator Sunglasses',
            'description' => 'Timeless aviator sunglasses with UV protection and lightweight metal frame.',
            'price'       => 799.00,
            'stock'       => 40,
            'image_url'   => 'images/sunglassess.webp',
        ]);

        Product::create([
            'name'        => 'Leather Tote Bag',
            'description' => 'Spacious leather tote bag ideal for daily use, office, or casual outings.',
            'price'       => 1899.00,
            'stock'       => 30,
            'image_url'   => 'images/bag.webp',
        ]);

        Product::create([
            'name'        => 'Denim Jacket',
            'description' => 'Classic blue denim jacket with a relaxed fit and durable stitching.',
            'price'       => 1299.00,
            'stock'       => 18,
            'image_url'   => 'images/jacket.webp',
        ]);

        Product::create([
            'name'        => 'Floral Summer Dress',
            'description' => 'Lightweight floral dress perfect for summer days and casual evenings.',
            'price'       => 999.00,
            'stock'       => 35,
            'image_url'   => 'images/dressman.webp',
        ]);


        Product::create([
            'name'        => 'Stainless Steel Water Bottle',
            'description' => 'Insulated stainless steel bottle that keeps drinks cold or hot for hours.',
            'price'       => 499.00,
            'stock'       => 60,
            'image_url'   => 'images/bottle.webp',
        ]);

        Product::create([
            'name'        => 'Scented Candle Set',
            'description' => 'Set of three scented candles designed to create a calm and cozy atmosphere.',
            'price'       => 699.00,
            'stock'       => 45,
            'image_url'   => 'images/candle.webp',
        ]);

        Product::create([
            'name'        => 'Yoga Mat',
            'description' => 'Non-slip yoga mat with comfortable cushioning for workouts and stretching.',
            'price'       => 799.00,
            'stock'       => 32,
            'image_url'   => 'images/yogamat.webp',
        ]);

        Product::create([
            'name'        => 'Decorative Cushion Cover Set',
            'description' => 'Set of four cushion covers with modern patterns to style your living room.',
            'price'       => 599.00,
            'stock'       => 38,
            'image_url'   => 'images/cusionset.webp',
        ]);
         Product::create([
            'name'        => 'Sport Shoes - Running Pro',
            'description' => 'Lightweight running shoes designed for comfort, stability, and daily training sessions.',
            'price'       => 1599.00,
            'stock'       => 20,
            'image_url'   => 'images/shooes.webp',
        ]);

    }
}