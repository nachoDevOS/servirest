<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class Item extends Model
{
    use RegistersUserEvents, SoftDeletes;
    protected $fillable = [
        'category_id', 'image', 'name', 'price', 'details', 'observation', 'typeSale', 'status', 'show_in_display',
        'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation',
    ];
    protected $casts = ['show_in_display' => 'boolean'];

    public function category() { return $this->belongsTo(Category::class, 'category_id')->withTrashed(); }
    public function itemStocks() { return $this->hasMany(ItemStock::class, 'item_id'); }
    public function saleDetails() { return $this->hasMany(SaleDetail::class, 'item_id'); }
}
