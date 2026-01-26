<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{User, Teacher, Student, Discipline, ClassGroup, Assessment, Grade};

class PolicyAndGradesTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user): string { return $user->createToken('api')->plainTextToken; }

    public function test_teacher_can_list_students()
    {
        $teacherUser = User::factory()->create(['role'=>'teacher']);
        Student::factory()->count(2)->create();
        $this->withHeader('Authorization','Bearer '.$this->tokenFor($teacherUser))
            ->getJson('/api/v1/students')
            ->assertOk();
    }

    public function test_student_cannot_list_students()
    {
        $studentUser = User::factory()->create(['role'=>'student']);
        $this->withHeader('Authorization','Bearer '.$this->tokenFor($studentUser))
            ->getJson('/api/v1/students')
            ->assertForbidden();
    }

    public function test_grade_creation_policy()
    {
        // Teacher owner of class
        $teacherOwnerUser = User::factory()->create(['role'=>'teacher']);
        $teacherOwner = Teacher::factory()->create(['user_id'=>$teacherOwnerUser->id]);

        // Another teacher
        $teacherOtherUser = User::factory()->create(['role'=>'teacher']);
        $teacherOther = Teacher::factory()->create(['user_id'=>$teacherOtherUser->id]);

        // Coordinator
        $coordinatorUser = User::factory()->create(['role'=>'coordinator']);

        // Student related
        $student = Student::factory()->create();

        $discipline = Discipline::factory()->create();
        $classGroup = ClassGroup::factory()->create(['teacher_id'=>$teacherOwner->id, 'discipline_id'=>$discipline->id]);
        $assessment = Assessment::factory()->create(['class_group_id'=>$classGroup->id]);

        $payload = ['assessment_id'=>$assessment->id,'student_id'=>$student->id,'value'=>9.2];

        // Owner teacher -> 200
        $this->withHeader('Authorization','Bearer '.$this->tokenFor($teacherOwnerUser))
            ->postJson('/api/v1/grades', $payload)->assertOk();

        // Other teacher -> 403
        $this->withHeader('Authorization','Bearer '.$this->tokenFor($teacherOtherUser))
            ->postJson('/api/v1/grades', $payload)->assertForbidden();

        // Coordinator -> 200
        $this->withHeader('Authorization','Bearer '.$this->tokenFor($coordinatorUser))
            ->postJson('/api/v1/grades', $payload)->assertOk();
    }
}
