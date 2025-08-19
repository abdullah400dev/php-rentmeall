<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LenderReviews extends Model
{
    use HasFactory;
    protected $fillable = ['render_id', 'lender_id', 'review', 'review_score'];
    
    public function user(){
       return $this->belongsTo(User::class, 'render_id');
    }
}
