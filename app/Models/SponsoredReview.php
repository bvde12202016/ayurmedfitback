<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SponsoredReview extends Model
{
    use HasFactory;
	protected $table = 'sponsored_review';
	protected $fillable = [
		'name',
		'review',
		'photo',
		
		
						
	];
}
