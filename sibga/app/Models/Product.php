<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    function rel_to_inventories(){
        return $this->hasMany(Inventory::class);
    }
    function galleries (){
        return $this->hasMany(Thumbnail::class, 'product_id');
    }
}
