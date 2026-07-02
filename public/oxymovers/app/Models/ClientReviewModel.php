<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClientReviewModel extends Model
{
    use HasFactory;
	use SoftDeletes;
	protected $table = 'client_review';
	protected $fillable = [
        'name',
		'position',
		'description',
		'image',
		
    ];
}
