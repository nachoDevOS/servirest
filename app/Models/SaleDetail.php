<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class SaleDetail extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = [
        'sale_id', 'item_id', 'typeSaleItem', 'price', 'quantity', 'amount',
        'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation',
    ];
    public function sale() { return $this->belongsTo(Sale::class, 'sale_id'); }
    public function item() { return $this->belongsTo(Item::class, 'item_id')->withTrashed(); }
    public function saleDetailItemSaleStock() { return $this->hasMany(SaleDetailItemSaleStock::class, 'saleDetail_id'); }
}
