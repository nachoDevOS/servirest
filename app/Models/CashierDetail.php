<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class CashierDetail extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = [
        'cashier_id', 'cashierMovement_id', 'type', 'status',
        'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation',
    ];
    public function detailCashes() { return $this->hasMany(CashierDetailCash::class, 'cashierDetail_id'); }
}
