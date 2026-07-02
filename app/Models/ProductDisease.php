<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDisease extends Model
{
    use HasFactory;
	protected $table = 'product_disease';


    protected $fillable = ['product_id','disease_id'];
}
