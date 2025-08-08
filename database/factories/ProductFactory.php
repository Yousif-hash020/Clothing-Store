<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Men\'s Clothing', 'Women\'s Clothing', 'Children\'s Clothing', 'Accessories'];
        $price = $this->faker->randomFloat(2, 10, 200);
        $hasSalePrice = $this->faker->boolean(30);
        
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraphs(3, true),
            'sku' => $this->faker->unique()->regexify('[A-Z]{3}[0-9]{4}'),
            'price' => $price,
            'sale_price' => $hasSalePrice ? $price * $this->faker->randomFloat(2, 0.5, 0.9) : null,
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'category' => $this->faker->randomElement($categories),
            'image' => 'products/' . $this->faker->numberBetween(1, 10) . '.jpg',
            'is_featured' => $this->faker->boolean(20),
            'is_active' => $this->faker->boolean(90),
        ];
    }
}