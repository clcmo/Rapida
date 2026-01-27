<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Student;

class StudentPolicy
{
    public function viewAny(User $user){ return $user->isTeacher() || $user->isCoordinator() || $user->isDirector(); }

    public function view(User $user, Student $student){
        if($user->isStudent()){
            return optional($user->student)->id === $student->id;
        }
        return $user->isTeacher() || $user->isCoordinator() || $user->isDirector();
    }

    public function create(User $user){ return $user->isCoordinator() || $user->isDirector(); }
    public function update(User $user, Student $student){ return $user->isCoordinator() || $user->isDirector(); }
    public function delete(User $user, Student $student){ return $user->isDirector(); }
}
