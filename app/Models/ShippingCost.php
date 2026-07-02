<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class ShippingCost extends Model
{
    protected $table = "shipping_cost";
    protected $fillable=['shipping_id','weight','price'];
}
