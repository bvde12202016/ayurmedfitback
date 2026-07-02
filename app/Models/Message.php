<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    public $fillable=['name','breadcrum_id','message','email','phone','read_at','photo','prescription','subject'];
}
