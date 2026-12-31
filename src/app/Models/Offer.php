<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Offer extends Model
{
    protected $fillable = ['company_id','title','description','domain','city','duration','skills_required','deadline','status'];
    protected function casts(): array { return ['deadline' => 'date']; }
    public function company() { return $this->belongsTo(User::class, 'company_id'); }
    public function applications() { return $this->hasMany(Application::class); }
    public function isOpen(): bool { return $this->status === 'open' && $this->deadline->isFuture(); }
}
