<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Student, Teacher, Discipline, ClassGroup, Assessment, Grade};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $director = User::create(['name'=>'Admin Diretor','email'=>'director@example.com','password'=>Hash::make('password'),'role'=>'director']);
        $teacherUser = User::create(['name'=>'Prof. Ana','email'=>'teacher@example.com','password'=>Hash::make('password'),'role'=>'teacher']);
        $teacher = Teacher::create(['user_id'=>$teacherUser->id]);

        $studentUser = User::create(['name'=>'Aluno João','email'=>'student@example.com','password'=>Hash::make('password'),'role'=>'student']);
        $student = Student::create(['user_id'=>$studentUser->id,'registration_code'=>'STD-001','birthdate'=>'2012-03-10']);

        $math = Discipline::create(['name'=>'Matemática']);
        $class = ClassGroup::create(['name'=>'6º A','year'=>2026,'teacher_id'=>$teacher->id,'discipline_id'=>$math->id]);

        $assess = Assessment::create(['class_group_id'=>$class->id,'title'=>'Prova 1','assessed_at'=>now()]);
        Grade::create(['assessment_id'=>$assess->id,'student_id'=>$student->id,'value'=>8.50]);
    }
}
