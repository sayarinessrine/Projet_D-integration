<?php

namespace Database\Factories;

use App;
use DateTime;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\commande>
 */
class CommandeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id'=>rand(1,100),
            'publication_id'=>rand(1,100),
            'dateL'=>  $this->faker->datetime(),
            'dateR'=>  $this->faker->datetime(),
            'prixTTc' => $this->faker->randomFloat(100,9000),
           
        ];
    }
}
