<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime'];

    public function isStudent(): bool { return $this->role === 'student'; }
    public function isResponsible(): bool { return $this->role === 'responsible'; }
    public function isTeacher(): bool { return $this->role === 'teacher'; }
    public function isCoordinator(): bool { return $this->role === 'coordinator'; }
    public function isDirector(): bool { return $this->role === 'director'; }

    public function student(){ return $this->hasOne(Student::class); }
    public function teacher(){ return $this->hasOne(Teacher::class); }
}
