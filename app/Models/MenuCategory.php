<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function menu() {

        return $this->hasMany('App\Models\Menu','menu_category_id','id')->where('parent_id',0);

    }
}
