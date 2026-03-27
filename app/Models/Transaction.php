<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class Transaction extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['status', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
}
