<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DailyMenu extends Model
{
    use SoftDeletes;
    protected $table = 'daily_menus';
    protected $fillable = ['title', 'date', 'active', 'observation'];
    protected $casts = ['active' => 'boolean', 'date' => 'date'];

    public function items()
    {
        return $this->belongsToMany(Item::class, 'daily_menu_items', 'daily_menu_id', 'item_id')
            ->where('items.deleted_at', null)->where('items.status', 1);
    }

    public function allItems()
    {
        return $this->belongsToMany(Item::class, 'daily_menu_items', 'daily_menu_id', 'item_id');
    }
}
