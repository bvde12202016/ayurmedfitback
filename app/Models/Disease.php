<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    use HasFactory;
	
	protected $table = 'disease';


    protected $fillable = ['title','show_home','image','status'];
}
