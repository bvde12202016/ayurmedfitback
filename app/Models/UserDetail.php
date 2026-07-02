<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;
	protected $table = 'user_details';


    protected $fillable = ['user_id','email','first_name','last_name','address_1','address_2','pin_code','state','city','phone_no'];
}
