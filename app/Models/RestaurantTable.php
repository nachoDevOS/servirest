<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RestaurantTable extends Model
{
    protected $table = 'restaurant_tables';
    protected $fillable = ['name', 'number', 'capacity', 'active', 'token'];
    protected $casts = ['active' => 'boolean'];

    public static function generateToken(): string
    {
        do { $token = Str::random(12); } while (self::where('token', $token)->exists());
        return $token;
    }

    public function sales() { return $this->hasMany(Sale::class, 'restaurant_table_id'); }
}
