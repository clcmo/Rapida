<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;
    protected $fillable=['class_group_id','title','assessed_at'];
    protected $casts=['assessed_at'=>'datetime'];
    public function classGroup(){ return $this->belongsTo(ClassGroup::class); }
    public function grades(){ return $this->hasMany(Grade::class); }
}
