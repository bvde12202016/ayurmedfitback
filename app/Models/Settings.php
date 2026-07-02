<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $fillable=['title','short_des','description','photo','address','phone','email',
	'logo',
	'twitter',
	'facebook',
	'instagram',
	'marquee',
	'linked_in',
	'bottom_logo',
	'banner_title',
	'banner_highlight',
	'banner_link',
	'photo_1',
	'photo_2',
	'photo_3',
	'photo_4',
	'brand_image',
	'health_image',
	'banner_2',
	'banner_1',
	'google_client_id',
	'google_client_secret',
	'google_redirect',
	'razorpay_secret_key',
	'razorpay_client_key',
	];
}
