<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WelcomeModel extends Model
{
    use HasFactory;
	use SoftDeletes;
	protected $table = 'welcome';
	protected $fillable = [
        'title',
		'summary',
		'description',
		'image',
		'title_1',
        'description_1',
		'title_2',
        'description_2',
		'title_3',
        'description_3',
		'title_4',
        'description_4',
        ];
}
