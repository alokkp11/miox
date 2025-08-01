<?php

namespace App\Models\Tixstock\Ftn;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FtnOrders extends Model
{
    use HasFactory;

    protected $table = 'ftn_orders';
    protected $guarded = [];
}
