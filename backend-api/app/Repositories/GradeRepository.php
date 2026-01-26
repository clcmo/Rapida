<?php
namespace App\Repositories;

use App\Models\Grade;

class GradeRepository
{
    public function byStudent(string $studentId){
        return Grade::with(['assessment'])->where('student_id',$studentId)->orderByDesc('id')->get();
    }
    public function create(array $data): Grade { return Grade::create($data); }
    public function findOrFail(string $id): Grade { return Grade::with('assessment')->findOrFail($id); }
    public function update(string $id, array $data): Grade { $g=Grade::findOrFail($id); $g->update($data); return $g->fresh(['assessment']); }
    public function delete(string $id): bool { return Grade::findOrFail($id)->delete(); }
}
