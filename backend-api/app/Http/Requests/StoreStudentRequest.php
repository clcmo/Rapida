<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'user_id'=>'required|exists:users,id',
            'registration_code'=>'required|string|unique:students,registration_code',
            'birthdate'=>'required|date'
        ];
    }
}
