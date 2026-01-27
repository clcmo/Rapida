<?php
namespace App\Services;

use App\Repositories\StudentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Student;

class StudentService
{
    public function __construct(private StudentRepository $repo){}
    public function paginate(int $perPage=15): LengthAwarePaginator { return $this->repo->paginate($perPage); }
    public function create(array $data): Student { return $this->repo->create($data); }
    public function findOrFail(string $id): Student { return $this->repo->findOrFail($id); }
    public function update(string $id, array $data): Student { return $this->repo->update($id,$data); }
    public function delete(string $id): bool { return $this->repo->delete($id); }
}
