<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class SaleDetailItemSaleStock extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = ['saleDetail_id', 'itemStock_id', 'quantity', 'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation'];
    public function saleDetail() { return $this->belongsTo(SaleDetail::class, 'saleDetail_id'); }
    public function itemStock() { return $this->belongsTo(ItemStock::class, 'itemStock_id'); }
}
