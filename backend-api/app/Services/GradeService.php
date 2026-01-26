<?php
namespace App\Services;

use App\Repositories\GradeRepository;
use App\Models\Grade;

class GradeService
{
    public function __construct(private GradeRepository $repo){}
    public function byStudent(string $studentId){ return $this->repo->byStudent($studentId); }
    public function create(array $data): Grade { return $this->repo->create($data); }
    public function findOrFail(string $id): Grade { return $this->repo->findOrFail($id); }
    public function update(string $id, array $data): Grade { return $this->repo->update($id,$data); }
    public function delete(string $id): bool { return $this->repo->delete($id); }
}
