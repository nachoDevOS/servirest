<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class Cashier extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['user_id', 'sale', 'title', 'observation', 'status', 'view', 'amountOpening', 'amountExpectedClosing', 'amountClosed', 'amountMissing', 'amountLeftover', 'closed_at', 'closeUser_id', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function userclose()
    {
        return $this->belongsTo(User::class, 'closeUser_id');
    }
    public function movements()
    {
        return $this->hasMany(CashierMovement::class, 'cashier_id');
    }
    public function details()
    {
        return $this->hasMany(CashierDetail::class, 'cashier_id');
    }
    public function sales()
    {
        return $this->hasMany(Sale::class, 'cashier_id')->withTrashed();
    }
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'cashier_id')->withTrashed();
    }
}
