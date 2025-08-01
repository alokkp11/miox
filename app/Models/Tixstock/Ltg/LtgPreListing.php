<?php

namespace App\Models\Tixstock\Ltg;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class LtgPreListing extends Model
{
    use HasFactory;
    
    use SoftDeletes;

    protected $table = 'ltg_pre_listing';

    protected $guarded = [];
}
