<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;
    protected $fillable=['assessment_id','student_id','value'];
    protected $casts=['value'=>'decimal:2'];
    public function assessment(){ return $this->belongsTo(Assessment::class); }
    public function student(){ return $this->belongsTo(Student::class); }
}
