<?php

namespace App\Models\Tixstock\Ltg;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveTgEvents extends Model
{
    use HasFactory;
    protected $table = 'live_tg_events';
    
    public function eventSections()
    {
        return $this->hasMany(LiveTgEventSections::class, 'Unique_id', 'Unique_id');
    }
}
