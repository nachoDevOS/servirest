<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class CashierDetailCash extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = [
        'cashierDetail_id', 'cash_value', 'quantity',
        'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation',
    ];
}
