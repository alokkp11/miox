<?php

namespace App\Models\Tixstock\Ltg;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LtgPreListingLogger extends Model
{
    use HasFactory;
    protected $table = 'ltg_pre_listing_logger';
    protected $guarded = [];
}
