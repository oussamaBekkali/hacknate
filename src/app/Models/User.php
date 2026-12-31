<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable
{
    protected $fillable = ['name','email','password','role','formation','skills','cv_url','company_name','city'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }
    public function offers() { return $this->hasMany(Offer::class, 'company_id'); }
    public function applications() { return $this->hasMany(Application::class, 'student_id'); }
}
