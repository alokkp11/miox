<?php

namespace App\Models\Tixstock\Viagogo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TixstockViagogoPreListing extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function event(){
        return $this->belongsTo(EventSectionData::class, 'viagogo_event_id', 'event_id');
    }
}
