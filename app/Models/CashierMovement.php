<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class CashierMovement extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = [
        'cashier_id', 'amount', 'observation', 'type', 'status',
        'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation',
    ];
    public function cashier() { return $this->belongsTo(Cashier::class, 'cashier_id'); }
    public function details() { return $this->hasMany(CashierDetail::class, 'cashierMovement_id'); }
    public function user() { return $this->belongsTo(User::class, 'registerUser_id'); }
}
