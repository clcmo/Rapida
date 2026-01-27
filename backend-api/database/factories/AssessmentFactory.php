<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\{Assessment, ClassGroup};

class AssessmentFactory extends Factory
{
    protected $model = Assessment::class;

    public function definition(): array
    {
        return [
            'class_group_id'=> ClassGroup::factory(),
            'title'=> 'Avaliação '.$this->faker->randomDigitNotNull(),
            'assessed_at'=> now(),
        ];
    }
}
