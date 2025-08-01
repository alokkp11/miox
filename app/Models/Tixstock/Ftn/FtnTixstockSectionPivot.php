<?php

namespace App\Models\Tixstock\Ftn;

use App\Models\Tixstock\TixstockEventSection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FtnTixstockSectionPivot extends Model
{
    use HasFactory;
    protected $table = 'ftn_tixstock_section_pivot';

    public function tixstockEventSection(){
        return $this->belongsTo(TixstockEventSection::class, 'tixstock_section_id', 'id');
    }

    public function ftnEventSection(){
        return $this->belongsTo(FtnEventSection::class, 'ftn_section_id', 'id');
    }
}
