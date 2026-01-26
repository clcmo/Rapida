<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GradeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=>$this->id,
            'value'=>$this->value,
            'assessment'=>[
                'id'=>$this->assessment->id,
                'title'=>$this->assessment->title,
                'assessed_at'=>optional($this->assessment->assessed_at)->toDateTimeString(),
                'class_group_id'=>$this->assessment->class_group_id
            ],
            'student_id'=>$this->student_id
        ];
    }
}
