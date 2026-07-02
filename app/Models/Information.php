<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Information extends Model
{
    use HasFactory;
	protected $table = 'information';


    protected $fillable = ['title','slug','photo','description','status','head','shop','help','company'];
	
	 public static function getInformationBySlug($slug){
        return Information::where('slug',$slug)->where('status','active')->first();
    }
}
