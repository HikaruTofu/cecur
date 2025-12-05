<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Project;
use App\Models\News;
use App\Models\Brand;
use App\Models\Multipic;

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
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            Schema::defaultStringLength(191);
            
            // Share mega menu data with all views
            View::composer('*', function ($view) {
                try {
                    // Projects Menu - Recent/Featured projects (limit 6 for performance)
                    $menuProjects = Project::select('id', 'name', 'p_image')
                        ->latest()
                        ->limit(6)
                        ->get();
                    
                    // News Menu - Latest news for each category
                    $menuLatestNews = News::select('id', 'title', 'image')
                        ->where('type', 'news')
                        ->latest()
                        ->first();
                    
                    $menuLatestBlog = News::select('id', 'title', 'image')
                        ->where('type', 'blog')
                        ->latest()
                        ->first();
                    
                    $menuLatestEvent = News::select('id', 'title', 'image')
                        ->where('type', 'event')
                        ->latest()
                        ->first();
                    
                    $menuLatestMedia = News::select('id', 'title', 'image')
                        ->where('type', 'media')
                        ->latest()
                        ->first();
                    
                    // Team Menu - Featured team members
                    $menuTeamMembers = Brand::select('id', 'brand_name', 'brand_image', 'jabatan')
                        ->limit(5)
                        ->get();
                    
                    // Partners Menu - Get LATEST partner logos (not old dummy data)
                    $menuPartners = Multipic::latest()
                        ->limit(6)
                        ->get();
                    
                    // Share all data globally
                    $view->with([
                        'menuProjects' => $menuProjects,
                        'menuLatestNews' => $menuLatestNews,
                        'menuLatestBlog' => $menuLatestBlog,
                        'menuLatestEvent' => $menuLatestEvent,
                        'menuLatestMedia' => $menuLatestMedia,
                        'menuTeamMembers' => $menuTeamMembers,
                        'menuPartners' => $menuPartners,
                    ]);
                } catch (\Exception $e) {
                    // Silently fail if database is not available
                }
            });
        } catch (\Exception $e) {
            // Database connection not available, skip schema configuration
        }
    }
}
