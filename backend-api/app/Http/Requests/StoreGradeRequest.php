<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'assessment_id'=>'required|exists:assessments,id',
            'student_id'=>'required|exists:students,id',
            'value'=>'required|numeric|min:0|max:10'
        ];
    }
}
