<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Services\StudentService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(private StudentService $service){ $this->middleware('auth:sanctum'); }

    public function index(Request $request){
        $this->authorize('viewAny', \App\Models\Student::class);
        $students = $this->service->paginate(15);
        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request){
        $this->authorize('create', \App\Models\Student::class);
        $student = $this->service->create($request->validated());
        return new StudentResource($student);
    }

    public function show(string $id){
        $student = $this->service->findOrFail($id);
        $this->authorize('view', $student);
        return new StudentResource($student);
    }

    public function update(UpdateStudentRequest $request, string $id){
        $student = $this->service->update($id, $request->validated());
        $this->authorize('update', $student);
        return new StudentResource($student);
    }

    public function destroy(string $id){
        $student = $this->service->findOrFail($id);
        $this->authorize('delete', $student);
        $this->service->delete($id);
        return response()->noContent();
    }
}
