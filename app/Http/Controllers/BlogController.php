<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    /**
     * Display a listing of blog posts
     */
    public function index(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 9);
            $category = $request->get('category', '');
            $search = $request->get('search', '');
            $featuredOnly = $request->get('featured_only', false);

            $endpoint = config('services.node_api.api_urls.getPublishedBlogs');

            $payload = [
                'page' => (int)$page,
                'limit' => (int)$limit,
                'category' => $category,
                'search' => $search,
                'featured_only' => (bool)$featuredOnly,
            ];

            Log::info('Fetching published blogs', $payload);

            $response = $this->nodeApi->postJson($endpoint, $payload);

            Log::info('Blogs response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'total_records' => $response['totalRecords'] ?? 0
            ]);

            $posts = [];
            $pagination = [
                'current_page' => $page,
                'total_pages' => 1,
                'total_records' => 0,
            ];

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                $posts = $response['data']['blogs'] ?? [];
                $pagination = [
                    'current_page' => $response['currentPage'] ?? $page,
                    'total_pages' => $response['totalPages'] ?? 1,
                    'total_records' => $response['totalRecords'] ?? 0,
                ];
            }

            // Get categories
            $categoriesData = $this->getBlogCategories();
            $categories = $this->extractCategoryNames($categoriesData);

            // Get featured blogs for sidebar
            $featuredBlogs = $this->getFeaturedBlogs(5);

            return view('pages.blog.index', compact('posts', 'pagination', 'categories', 'featuredBlogs'));

        } catch (\Exception $e) {
            Log::error('BlogController@index Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return view('pages.blog.index', [
                'posts' => [],
                'pagination' => ['current_page' => 1, 'total_pages' => 1, 'total_records' => 0],
                'categories' => [],
                'featuredBlogs' => [],
            ])->with('error', 'Unable to load blog posts at the moment.');
        }
    }

    /**
     * Display the specified blog post
     */
    public function show($slug)
    {
        try {
            $endpoint = config('services.node_api.api_urls.getBlogBySlug');

            $payload = [
                'slug' => $slug
            ];

            Log::info('Fetching blog by slug', $payload);

            $response = $this->nodeApi->postJson($endpoint, $payload);
            // dd($response['data'],$response);
            Log::info('Blog details response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'has_blog' => isset($response['data']['blog'])
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1 && isset($response['data'])) {
                $post = $response['data'];

                // Get related posts
                $relatedPosts = $this->getRelatedPosts($post['category'] ?? '', $post['_id'] ?? null);

                // Get featured blogs for sidebar
                $featuredBlogs = $this->getFeaturedBlogs(5);

                return view('pages.blog.show', compact('post', 'relatedPosts', 'featuredBlogs'));
            }

            abort(404, 'Blog post not found');

        } catch (\Exception $e) {
            Log::error('BlogController@show Error', [
                'slug' => $slug,
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            abort(404, 'Blog post not found');
        }
    }

    /**
     * Get blog categories
     */
    private function getBlogCategories()
    {
        try {
            $endpoint = config('services.node_api.api_urls.getBlogCategories');
            $response = $this->nodeApi->postJson($endpoint, []);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data']['categories'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching blog categories', ['error' => $e->getMessage()]);
            return [];
        }
    }

    private function extractCategoryNames($categoriesData)
    {
        if (empty($categoriesData)) {
            return [];
        }

        // If categories are already strings, return as is
        if (is_string($categoriesData[0] ?? null)) {
            return $categoriesData;
        }

        // If categories are objects/arrays, extract the name/title field
        $categoryNames = [];
        foreach ($categoriesData as $category) {
            if (is_array($category)) {
                // Try different possible field names
                $name = $category['name'] ?? $category['title'] ?? $category['category'] ?? $category['_id'] ?? null;
                if ($name) {
                    $categoryNames[] = $name;
                }
            } elseif (is_string($category)) {
                $categoryNames[] = $category;
            }
        }

        return array_unique($categoryNames);
    }

    /**
     * Get featured blogs
     */
    private function getFeaturedBlogs($limit = 5)
    {
        try {
            $endpoint = config('services.node_api.api_urls.getFeaturedBlogs');

            $payload = [
                'limit' => $limit
            ];

            $response = $this->nodeApi->postJson($endpoint, $payload);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data']['blogs'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching featured blogs', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get related posts by category
     */
    private function getRelatedPosts($category, $excludeId = null, $limit = 3)
    {
        try {
            $endpoint = config('services.node_api.api_urls.getPublishedBlogs');

            $payload = [
                'page' => 1,
                'limit' => $limit + 1, // Get one extra in case we need to exclude current post
                'category' => $category,
            ];

            $response = $this->nodeApi->postJson($endpoint, $payload);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                $posts = $response['data']['blogs'] ?? [];

                // Filter out current post if needed
                if ($excludeId) {
                    $posts = array_filter($posts, function($post) use ($excludeId) {
                        return ($post['_id'] ?? null) !== $excludeId;
                    });
                }

                return array_slice($posts, 0, $limit);
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching related posts', ['error' => $e->getMessage()]);
            return [];
        }
    }
}
