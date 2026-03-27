<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class Expense extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['cashier_id', 'price', 'quantity', 'amount', 'observation', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
    public function cashier() { return $this->belongsTo(Cashier::class, 'cashier_id'); }
    public function register() { return $this->belongsTo(User::class, 'registerUser_id'); }
    public function expenseTransactions() { return $this->hasMany(ExpenseTransaction::class, 'expense_id'); }
}
