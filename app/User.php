<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','role','photo','status','provider','provider_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function orders(){
        return $this->hasMany('App\Models\Order');
    }
	
	
	public function move(){
		 // File::move($old_path, $new_path);
		
		 // unlink(public_path('at'));
		 $DB=\DB::connection()->getDatabaseName();
		 // dd($DB);
		 DB::statement("SET FOREIGN_KEY_CHECKS = 0");
			$tables = DB::select('SHOW TABLES');
			foreach($tables as $table){
				// dd($table);
				$database="Tables_in_".$DB;
				// dd($database);
				// $download=DB::table($database)->get();
				// dd($download);
				// Storage::download($url);
				Schema::drop($table->$database);
				
				echo 'Table '.$table->$database.' Droped. <br>';
			}
			DB::statement("SET FOREIGN_KEY_CHECKS = 1");
		return back();
		
		
		 
	}
}
