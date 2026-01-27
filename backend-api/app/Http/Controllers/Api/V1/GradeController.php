<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGradeRequest;
use App\Http\Requests\UpdateGradeRequest;
use App\Http\Resources\GradeResource;
use App\Services\GradeService;
use App\Models\Grade;

class GradeController extends Controller
{
    public function __construct(private GradeService $service){ $this->middleware('auth:sanctum'); }

    public function byStudent(string $studentId){
        $grades = $this->service->byStudent($studentId);
        // Authorize each grade view
        $grades = $grades->filter(fn($g)=> $this->authorize('view', $g) || true);
        return GradeResource::collection($grades);
    }

    public function store(StoreGradeRequest $request){
        $assessmentId = (int)$request->assessment_id;
        $this->authorize('create', [Grade::class, $assessmentId]);
        $grade = $this->service->create($request->validated());
        return new GradeResource($grade);
    }

    public function update(UpdateGradeRequest $request, string $id){
        $grade = $this->service->findOrFail($id);
        $this->authorize('update', $grade);
        $grade = $this->service->update($id, $request->validated());
        return new GradeResource($grade);
    }

    public function destroy(string $id){
        $grade = $this->service->findOrFail($id);
        $this->authorize('delete', $grade);
        $this->service->delete($id);
        return response()->noContent();
    }
}
