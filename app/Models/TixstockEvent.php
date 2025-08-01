<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TixstockEvent extends Model
{
    protected $guarded = [];
    
    public function homeclub(){
        return $this->belongsTo(TixstockEventClub::class,'club_1_id','id');
    }
    
    public function awayclub(){
        return $this->belongsTo(TixstockEventClub::class,'club_2_id','id');
    }
    
    public function venue(){
        return $this->belongsTo(TixstockEventVenue::class,'venue_id');
    }
    
    public function category(){
        return $this->belongsTo(TixstockEventCategory::class,'category_id');
    }
    public function allCategory(){
        return $this->hasMany(TixstockEventCategory::class,'category_id');
    }
}