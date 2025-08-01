<?php

namespace App\Models\Tixstock\Ltg;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveTgEventSections extends Model
{
    use HasFactory;
    protected $table = 'live_tg_event_sections';

    public function event()
    {
        return $this->belongsTo(LiveTgEvents::class, 'Unique_id', 'Unique_id');
    }
}
