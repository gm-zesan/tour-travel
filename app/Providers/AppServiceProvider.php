<?php

namespace App\Providers;

use App\Http\Controllers\PageController;
use App\Models\Blog;
use App\Models\CountryDetails;
use App\Models\Theme;
use App\Models\ThemeColorSet;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // $this->app->singleton(PageController::class, function ($app) {
        //     return new PageController();
        // });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('frontend.*', function ($view) {
            $blogs = Blog::latest()->take(2)->get();
            $theme = Theme::where('status', 1)->first();
            $themeColorSet = $theme ? ThemeColorSet::find($theme->theme_color_set_id) : null;
            $location = 'frontend.' . $theme->slug;
            $locationURL = 'frontend/' . $theme->slug;
            // $country = CountryDetails::wherehas('visa_types')->get();
            $view->with('commonBlogs', $blogs)->with('location', $location)->with('locationURL', $locationURL)->with('themeColorSet', $themeColorSet);
        });
    }
}
