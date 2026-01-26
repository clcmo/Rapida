<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('student');
        return [
            'registration_code'=>'sometimes|string|unique:students,registration_code,'.$id,
            'birthdate'=>'sometimes|date'
        ];
    }
}
