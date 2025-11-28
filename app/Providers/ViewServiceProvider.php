<?php

namespace App\Providers;

use App\Models\Venue;
use App\Models\EventCategory;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
   public function boot(): void
    {
        // Share data with all views
        View::composer('*', function ($view) {
            // Current year for footer
            $view->with('currentYear', date('Y'));
        });

        // Share event categories with specific views
        // Share event categories with specific views
        View::composer(['components.header', 'pages.events.*'], function ($view) {
            try {
                $nodeApi = app(NodeApiService::class);
                $endpoint = config('services.node_api.api_urls.getCategoryList', 'user/getCategoryList');
                $response = $nodeApi->post($endpoint, []); // Public endpoint, no payload needed

                $categories = $response['data']['categories'] ?? [];
                // Transform categories to include slug
                $eventCategories = array_map(function ($category) {
                    return [
                        'name' => $category['name'],
                        'slug' => \Illuminate\Support\Str::slug($category['name']),
                        '_id' => $category['_id'],
                    ];
                }, $categories);

                // Sort categories by name
                usort($eventCategories, fn($a, $b) => strcmp($a['name'], $b['name']));

                $view->with('eventCategories', $eventCategories);
            } catch (\Exception $e) {
                Log::error('ViewServiceProvider: Failed to fetch event categories', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $view->with('eventCategories', []);
            }
        });

        // Share popular venues
        View::composer('components.footer', function ($view) {
            $popularVenues = Venue::active()
                ->withCount('events')
                ->orderByDesc('events_count')
                ->take(6)
                ->get();

            $view->with('popularVenues', $popularVenues);
        });
    }
}
