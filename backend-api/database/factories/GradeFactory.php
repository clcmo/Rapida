<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\{Grade, Assessment, Student};

class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition(): array
    {
        return [
            'assessment_id'=> Assessment::factory(),
            'student_id'=> Student::factory(),
            'value'=> $this->faker->randomFloat(2,0,10)
        ];
    }
}
