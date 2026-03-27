<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class Category extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['name', 'observation', 'status', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
    public function items() { return $this->hasMany(Item::class, 'category_id'); }
}
