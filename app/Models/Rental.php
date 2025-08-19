<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'item_id','rental_date','return_date', 'status'];

    public function item(){
      return $this->belongsTo(Item::class, 'item_id');
    }

    public function lender(){
        return $this->belongsTo(User::class, 'user_id');
      }
      
      public function reviews(){
          return $this->hasOne(Review::class, 'item_id');
      }
      
        public function lendnerreviews(){
          return $this->hasOne(LenderReviews::class, 'render_id');
      }
}
