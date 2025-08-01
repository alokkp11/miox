<?php

namespace App\Models\Tixstock\FP;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FPEvent extends Model
{
    use HasFactory;

    protected $table = 'fp_events';
    protected $guarded = [];
}
