<?php
namespace App\Policies;

use App\Models\{User, Grade, Assessment};

class GradePolicy
{
    public function view(User $user, Grade $grade)
    {
        if ($user->isStudent()) {
            return optional($user->student)->id === $grade->student_id;
        }
        if ($user->isTeacher()) {
            $teacherId = optional($user->teacher)->id;
            $gradeTeacherId = optional($grade->assessment->classGroup->teacher)->id ?? null;
            return $teacherId && $gradeTeacherId && $teacherId === $gradeTeacherId;
        }
        return $user->isCoordinator() || $user->isDirector();
    }

    public function create(User $user, int $assessmentId)
    {
        if ($user->isCoordinator() || $user->isDirector()) return true;
        if ($user->isTeacher()) {
            $assessment = Assessment::with('classGroup.teacher')->find($assessmentId);
            $teacherId = optional($user->teacher)->id;
            $ownerId   = optional(optional($assessment)->classGroup->teacher)->id;
            return $assessment && $teacherId && $ownerId && $teacherId === $ownerId;
        }
        return false;
    }

    public function update(User $user, Grade $grade){ return $this->view($user,$grade); }
    public function delete(User $user, Grade $grade){ return $user->isCoordinator() || $user->isDirector(); }
}
