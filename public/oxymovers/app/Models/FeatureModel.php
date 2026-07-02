<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeatureModel extends Model
{
     use HasFactory;
	use SoftDeletes;
	protected $table = 'feature';
	protected $fillable = [
        'heading_1',
		'heading_2',
		'heading_3',
		'heading_4',
		'heading_5',
        'heading_6',
        'description_1',
        'description_2',
        'description_3',
        'description_4',
        'description_5',
        'description_6',];} 