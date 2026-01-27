<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Discipline;

class DisciplineFactory extends Factory
{
    protected $model = Discipline::class;
    public function definition(): array { return ['name'=>$this->faker->unique()->word()]; }
}
