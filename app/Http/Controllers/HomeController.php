<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Venue;
use App\Models\Influencer;
use App\Models\Testimonial;
use App\Models\Post;
use App\Services\NodeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    public function index()
    {
        try {
            // Get banners for the slider
            $banners = $this->getActiveBanners();

            // Get featured events from API
            $featuredEvents = $this->getFeaturedEvents(1, 10);

            // Get trending events from API
            $trendingEvents = $this->getTrendingEvents(1, 10);

            // Get venues
            $venues = Venue::where('status', 'active')
                ->withCount('events')
                ->orderBy('order')
                ->take(6)
                ->get();

            // Get influencers/team members
            $influencers =  $this->getFeaturedInfluencers(1, 10);

            // Get testimonials
            $testimonials = $this->getTestimonial();

            // Get featured blogs or latest blogs
            $latestPosts = $this->getHomepageBlogs(5);

            // Luxury Section
            $luxurySection = $this->getHomepageLuxurySection();
            // dd($luxurySection);
            return view('pages.index', compact(
                'banners',
                'featuredEvents',
                'venues',
                'trendingEvents',
                'influencers',
                'testimonials',
                'latestPosts',
                'luxurySection'
            ));
        } catch (\Exception $e) {
            Log::error('HomeController@index Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Fallback to empty arrays on error
            return view('pages.index', [
                'banners' => Banner::where('is_active', 1)->orderBy('order')->get(),
                'featuredEvents' => [],
                'venues' => Venue::where('status', 'active')->take(6)->get(),
                'trendingEvents' => [],
                'influencers' => Influencer::where('status', 'active')->take(6)->get(),
                'testimonials' => Testimonial::where('is_active', 'true')->take(6)->get(),
                'latestPosts' => Post::where('status', 'published')->take(3)->get(),
            ])->with('error', 'Some content could not be loaded at the moment.');
        }
    }

    private function getHomepageBlogs($limit = 5)
    {
        try {
            // First try to get featured blogs
            $featuredEndpoint = config('services.node_api.api_urls.getFeaturedBlogs');

            $payload = [
                'limit' => $limit
            ];

            Log::info('Fetching featured blogs for homepage', $payload);

            $response = $this->nodeApi->postJson($featuredEndpoint, $payload);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                $blogs = $response['data']['blogs'] ?? [];

                if (count($blogs) > 0) {
                    Log::info('Using featured blogs for homepage', ['count' => count($blogs)]);
                    return $blogs;
                }
            }

            // If no featured blogs, get latest blogs
            Log::info('No featured blogs found, fetching latest blogs');

            $latestEndpoint = config('services.node_api.api_urls.getPublishedBlogs');

            $latestPayload = [
                'page' => 1,
                'limit' => $limit,
                'featured_only' => false
            ];

            $latestResponse = $this->nodeApi->postJson($latestEndpoint, $latestPayload);

            if (isset($latestResponse['ResponseCode']) && $latestResponse['ResponseCode'] == 1) {
                $blogs = $latestResponse['data']['blogs'] ?? [];
                Log::info('Using latest blogs for homepage', ['count' => count($blogs)]);
                return $blogs;
            }

            return [];

        } catch (\Exception $e) {
            Log::error('Error fetching homepage blogs', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return [];
        }
    }


    private function getActiveBanners()
    {
        try {
            $endpoint = config('services.node_api.api_urls.getActiveBanners');

            Log::info('Fetching active banners');

            // POST request with empty payload
            $response = $this->nodeApi->postJson($endpoint, []);

            Log::info('Banners response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null,
                'count' => isset($response['data']['banners']) ? count($response['data']['banners']) : 0
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data']['banners'] ?? [];
            }

            return [];

        } catch (\Exception $e) {
            Log::error('Error fetching banners', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return [];
        }
    }

    private function getHomepageLuxurySection(){
        $slug = "homepage-luxury";
        try {
            $endpoint = config('services.node_api.api_urls.cmsPageBySlug');
            $payload = [
                'slug' => $slug
            ];

            // Log::info('Fetching CMS page', [
            //     'slug' => $slug,
            //     'endpoint' => $endpoint,
            //     'payload' => $payload
            // ]);

            $response = $this->nodeApi->post($endpoint, $payload);

            // Log::info('CMS page response', [
            //     'response_code' => $response['ResponseCode'] ?? null,
            //     'has_page' => isset($response['data']['page'])
            // ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1 && isset($response['data'])) {
                // Page data is directly in 'data', not 'data.page'
                $page = $response['data'];
                return $page;
            }

            // If page not found, return 404
            abort(404, $response['ResponseMsg'] ?? 'Page not found');
        } catch (\Exception $e) {
            Log::error('CMSController@show Error', [
                'slug' => $slug,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            abort(404, 'Page not found');
        }
    }

    private function getTestimonial()
    {
        try {
            $endpoint = config('services.node_api.api_urls.getTestimonial');

            Log::info('Fetching testimonial');

            // POST request with empty payload
            $response = $this->nodeApi->post($endpoint);
            // dd($response);
            Log::info('Testimonial response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null,
                'count' => isset($response['data']['testimonials']) ? count($response['data']['testimonials']) : 0
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data']['testimonials'] ?? [];
            }

            return [];

        } catch (\Exception $e) {
            Log::error('Error fetching testimonials', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return [];
        }
    }

    /**
     * Get featured events from API
     */
    private function getFeaturedEvents($page = 1, $limit = 10)
    {
        try {
            $endpoint = config('services.node_api.api_urls.getFeaturedEvents');

            $payload = [
                'page' => $page,
                'limit' => $limit,
            ];

            Log::info('Fetching featured events', $payload);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Featured events response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null,
                'count' => isset($response['data']['events']) ? count($response['data']['events']) : 0
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data']['events'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching featured events', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return [];
        }
    }

    /**
     * Get trending events from API
     */
    private function getTrendingEvents($page = 1, $limit = 10)
    {
        try {
            $endpoint = config('services.node_api.api_urls.getTrendingEvents');

            $payload = [
                'page' => $page,
                'limit' => $limit,
            ];

            Log::info('Fetching trending events', $payload);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Trending events response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null,
                'count' => isset($response['data']['events']) ? count($response['data']['events']) : 0
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data']['events'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching trending events', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return [];
        }
    }
    /**
     * Get both featured and trending events in one call
     */
    private function getFeaturedAndTrendingEvents($page = 1, $limit = 6, $type = 'all')
    {
        try {
            $endpoint = config('services.node_api.api_urls.getFeaturedAndTrendingEvents');

            $payload = [
                'page' => $page,
                'limit' => $limit,
                'type' => $type, // 'all', 'featured', or 'trending'
            ];

            Log::info('Fetching featured and trending events', $payload);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Combined events response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'featured_count' => isset($response['data']['featured']) ? count($response['data']['featured']) : 0,
                'trending_count' => isset($response['data']['trending']) ? count($response['data']['trending']) : 0
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return [
                    'featured' => $response['data']['featured'] ?? [],
                    'trending' => $response['data']['trending'] ?? [],
                ];
            }

            return [
                'featured' => [],
                'trending' => [],
            ];
        } catch (\Exception $e) {
            Log::error('Error fetching combined events', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return [
                'featured' => [],
                'trending' => [],
            ];
        }
    }

    private function getFeaturedInfluencers($page = 1, $limit = 10)
    {
        try {
            $endpoint = config('services.node_api.api_urls.getFeaturedMembers');

            $payload = [
                'page' => $page,
                'limit' => $limit,
            ];

            Log::info('Fetching featured members', $payload);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Featured members response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null,
                'count' => isset($response['data']['members']) ? count($response['data']['members']) : 0
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data']['members'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching featured members', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return [];
        }
    }
}
