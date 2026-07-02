<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SettingModel extends Model
{
    use HasFactory;
	use SoftDeletes;
	protected $table = 'settings';
	protected $fillable = [
        'title',
        'logo',
		'email',
		'phone_no',
		'address',
		'fb_link',
		'twitter_link',
		'linked_in_link',
		'instagram_link',
		'contact_person_1',
		'contact_person_2',
		'contact_person_3',
		'about_heading',
		'description',
		
    ];
}
