<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable=['user_id','registration_code','birthdate'];
    protected $casts=['birthdate'=>'date'];
    public function user(){ return $this->belongsTo(User::class); }
    public function grades(){ return $this->hasMany(Grade::class); }
}
