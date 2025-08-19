<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'item_id', 'review', 'review_score'];
    
    public function user(){
       return $this->belongsTo(User::class, 'user_id');
    }
}
