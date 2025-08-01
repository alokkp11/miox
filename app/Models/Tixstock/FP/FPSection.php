<?php

namespace App\Models\Tixstock\FP;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FPSection extends Model
{
    use HasFactory;
    
    protected $table = 'fp_sections';

    protected $guarded = [];
}
