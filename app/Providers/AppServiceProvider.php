<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Settings;
use App\Models\Information;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Disease;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
		$this->app->bind('path.public', function() {
        return realpath(base_path().'/public/');
    });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
		Paginator::useBootstrap();
		view()->composer(
		'frontend.layout.master',function($view){
			$view->with([
			'setting'     => optional(Settings::first()),
			'information' => Information::where('company',1)->get(),
			'help'        => Information::where('help',1)->get(),
			'brands'      => Brand::get(),
			'menu'        => Category::getAllParentWithChild_formenu(),
			'diseases'    => Disease::get(),
			]);
		});
    }
}
