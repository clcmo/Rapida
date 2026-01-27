<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\{ClassGroup, Teacher, Discipline};

class ClassGroupFactory extends Factory
{
    protected $model = ClassGroup::class;

    public function definition(): array
    {
        return [
            'name'=> $this->faker->randomElement(['6º A','7º B','8º C']),
            'year'=> (int)date('Y'),
            'teacher_id'=> Teacher::factory(),
            'discipline_id'=> Discipline::factory(),
        ];
    }
}
