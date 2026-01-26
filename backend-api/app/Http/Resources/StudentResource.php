<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=>$this->id,
            'registration_code'=>$this->registration_code,
            'birthdate'=>optional($this->birthdate)->toDateString(),
            'user'=>[
                'id'=>$this->user->id,
                'name'=>$this->user->name,
                'email'=>$this->user->email,
                'role'=>$this->user->role
            ]
        ];
    }
}
