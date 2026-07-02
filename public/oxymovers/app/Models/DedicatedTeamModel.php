<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DedicatedTeamModel extends Model
{
    use HasFactory;
	use SoftDeletes;
	protected $table = 'dedicated_team';
	protected $fillable = [
        'name',
		'position',
		
		'image',
		
    ];
}
