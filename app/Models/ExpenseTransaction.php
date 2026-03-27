<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class ExpenseTransaction extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['transaction_id', 'expense_id', 'type', 'cashier_id', 'paymentType', 'amount', 'observation', 'status', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
    public function expense() { return $this->belongsTo(Expense::class, 'expense_id'); }
    public function transaction() { return $this->belongsTo(Transaction::class, 'transaction_id'); }
}
