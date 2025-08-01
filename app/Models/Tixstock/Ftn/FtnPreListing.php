<?php

namespace App\Models\Tixstock\Ftn;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FtnPreListing extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $guarded  =[];
}
