<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassGroup extends Model
{
    use HasFactory;
    protected $fillable=['name','year','teacher_id','discipline_id'];
    protected $casts=['year'=>'integer'];
    public function teacher(){ return $this->belongsTo(Teacher::class); }
    public function discipline(){ return $this->belongsTo(Discipline::class); }
    public function assessments(){ return $this->hasMany(Assessment::class); }
}
