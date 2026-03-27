<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class UnitType extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['name', 'abbreviation', 'status', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
}
