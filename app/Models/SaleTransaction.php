<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class SaleTransaction extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['transaction_id', 'sale_id', 'paymentType', 'amount', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
    public function transaction() { return $this->belongsTo(Transaction::class, 'transaction_id'); }
}
