<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ClientScope;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Item extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = ['user_id', 'title', 'category', 'description', 'pics', 'postcode', 'address', 'item_value', 'rental_days', 'day_price', 'week_price', 'month_price', 'status'];

    protected $casts = [
       // 'user_id' => 'string',
    ];


    public function rent(){
      return $this->hasMany(Rental::class, 'item_id');
    }

    public function owner(){
      return $this->belongsTo(User::class, 'user_id')->withDefault([
        'name' => 'Guest User',
    ]);
    }

    public function reviews(){
      return $this->hasMany(Review::class, 'item_id');
    }
    
     public function scopeActive($query)
    {
        $query->where('id', 1);
    }
    
    protected function createdAt():Attribute{
        return Attribute::make(
        get: fn($value) => Carbon::createFromFormat('Y-m-d H:i:s', $value)
                                    ->format('m/d/Y'),
    );
    }
    

}
