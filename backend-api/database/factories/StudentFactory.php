<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\{User, Student};

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $user = User::factory()->create(['role'=>'student']);
        return [
            'user_id'=>$user->id,
            'registration_code'=>'STD-'.$this->faker->unique()->numberBetween(100,999),
            'birthdate'=>$this->faker->date('Y-m-d','2015-12-31')
        ];
    }
}
