<?php
namespace App\Repositories;

use App\Models\Student;

class StudentRepository
{
    public function paginate(int $perPage=15){ return Student::with('user')->paginate($perPage); }
    public function create(array $data): Student { return Student::create($data); }
    public function findOrFail(string $id): Student { return Student::with('user')->findOrFail($id); }
    public function update(string $id, array $data): Student {
        $student = Student::findOrFail($id);
        $student->update($data);
        return $student->fresh(['user']);
    }
    public function delete(string $id): bool { return Student::findOrFail($id)->delete(); }
}
