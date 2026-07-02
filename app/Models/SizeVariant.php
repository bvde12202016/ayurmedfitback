<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeVariant extends Model
{
    use HasFactory;
	protected $table = 'size_variant';


    protected $fillable = ['product_id','weight', 'size','sale_price','price','image','stock'];
}
