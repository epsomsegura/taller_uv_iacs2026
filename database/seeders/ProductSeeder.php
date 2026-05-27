<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Provider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = Provider::pluck('id')->toArray();
        $categories = Category::pluck('id')->toArray();

        Product::factory(30)->make()->each(function ($product) use ($providers, $categories) {
            $product->provider_id = fake()->randomElement($providers);
            $product->save();

            // Asignar 1-3 categorías aleatorias al producto
            $categoriesForProduct = fake()->randomElements(
                $categories,
                fake()->numberBetween(1, 3)
            );
            $product->categories()->attach($categoriesForProduct);
        });
    }
}
