<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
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
        Paginator::useBootstrap();

        view()->composer('frontend.layout.master', function ($view) {

            // Cache all global layout data for 60 minutes
            // to avoid 6 DB queries on every single page request.
            // Call Cache::forget('layout_data') if you update settings/brands/etc.
            $data = Cache::remember('layout_data', now()->addMinutes(60), function () {
                return [
                    'setting'     => optional(Settings::first()),
                    'information' => Information::where('company', 1)->get(),
                    'help'        => Information::where('help', 1)->get(),
                    'brands'      => Brand::get(),
                    'menu'        => Category::getAllParentWithChild_formenu(),
                    'diseases'    => Disease::get(),
                ];
            });

            $view->with($data);
        });
    }
}
