<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class ItemStock extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = [
        'item_id', 'lote', 'expirationDate', 'pricePurchase', 'quantity', 'stock', 'type', 'observation',
        'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation',
    ];
    public function item() { return $this->belongsTo(Item::class, 'item_id')->withTrashed(); }
    public function register() { return $this->belongsTo(User::class, 'registerUser_id'); }
    public function saleDetailItemSaleStocks() { return $this->hasMany(SaleDetailItemSaleStock::class, 'itemStock_id'); }
}
