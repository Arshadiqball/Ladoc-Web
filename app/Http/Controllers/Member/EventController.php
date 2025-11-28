<?php

namespace App\Http\Controllers\Member;

use Illuminate\Http\Request;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;

class EventController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    /** --------------------------------------------------------------
     *  INDEX – list events (All / Trending / Featured) + filters
     *  -------------------------------------------------------------- */
    public function index(Request $request)
    {
        $token = Session::get('node_token');

        // ----- query params ------------------------------------------------
        $tab      = $request->get('tab', 'all');          // all|trending|featured
        $page     = (int) $request->get('page', 1);
        $limit    = 12; // Fixed for consistency with design
        $search   = $request->get('search', '');
        $category = $request->get('category', '');
        $date     = $request->get('date', '');

        Log::info('Member Event index', compact('tab', 'page', 'search', 'category', 'date'));

        // ----- fetch events ------------------------------------------------
        $events = $this->fetchEvents($tab, $page, $limit, $search, $category, $date, $token);

        // ----- fetch categories (for dropdown) -----------------------------
        $categories = $this->getEventCategories($token);
        // dd($events);
        // ----- view --------------------------------------------------------
        return view('member.events.index', compact(
            'events', 'categories', 'tab', 'search', 'category', 'date'
        ));
    }

    /** --------------------------------------------------------------
     *  SHOW – single event (public API getEventById)
     *  -------------------------------------------------------------- */
    public function show($eventId)
    {
        $token = Session::get('node_token');
        $payload = ['event_id' => $eventId];

        $endpoint = $token
            ? config('services.node_api.api_urls.eventDetails')
            : config('services.node_api.api_urls.getEventById');

        $response = $this->nodeApi->post($endpoint, $payload, $token);

        if (!isset($response['ResponseCode']) || $response['ResponseCode'] != 1) {
            abort(404, 'Event not found');
        }

        $event = $response['data']['event'] ?? $response['data'] ?? null;
        if (!$event) {
            abort(404, 'Event not found');
        }

        return view('member.events.show', compact('event'));
    }

    /* -----------------------------------------------------------------
     *  PRIVATE HELPERS
     * ----------------------------------------------------------------- */

    /** fetch events according to the selected tab */
    private function fetchEvents($tab, $page, $limit, $search, $category, $date, $token)
    {
        $payload = [
            'page'   => (string) $page,
            'limit'  => (string) $limit,
            'search' => $search,
            'filter' => $category,
            'date'   => $date,
        ];

        // Choose endpoint
        $endpoint = match ($tab) {
            'trending' => config('services.node_api.api_urls.getTrendingEvents'),
            'featured' => config('services.node_api.api_urls.getFeaturedEvents'),
            default    => config('services.node_api.api_urls.homeEventListing'),
        };

        try {
            $response = $this->nodeApi->post($endpoint, $payload, $token);

            if (!isset($response['data']['events']) || !isset($response['totalRecords'])) {
                Log::warning('Invalid API response', ['response' => $response]);
                return $this->emptyResult($limit);
            }

            $eventsData = $response['data']['events'] ?? [];
            $totalRecords = (int) ($response['totalRecords'] ?? 0);
            $totalPages = $totalRecords > 0 ? ceil($totalRecords / $limit) : 1;

            return [
                'data' => $eventsData,
                'pagination' => [
                    'current_page'   => $page,
                    'total_pages'    => $totalPages,
                    'total_records'  => $totalRecords,
                    'per_page'       => $limit,
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Event fetch error', ['error' => $e->getMessage()]);
            return $this->emptyResult($limit);
        }
    }

    /** empty result structure */
    private function emptyResult($limit)
    {
        return [
            'data' => [],
            'pagination' => [
                'current_page'   => 1,
                'total_pages'    => 1,
                'total_records'  => 0,
                'per_page'       => $limit,
            ],
        ];
    }

    /** fetch categories – returns array of objects [{name:…, _id:…}, …] */
    private function getEventCategories($token = null)
    {
        try {
            $endpoint = config('services.node_api.api_urls.getCategoryList');
            $response = $this->nodeApi->post($endpoint, [], $token);

            return collect($response['data'] ?? []);
        } catch (\Exception $e) {
            Log::warning('Error fetching categories: ' . $e->getMessage());

            // Fallback categories
            return collect([
                ['name' => 'BreakfastX', '_id' => 'breakfast'],
                ['name' => 'Lunch', '_id' => 'lunch'],
                ['name' => 'Dinner', '_id' => 'dinner'],
                ['name' => 'Brunch', '_id' => 'brunch'],
                ['name' => 'Club', '_id' => 'club'],
                ['name' => 'Pool and Beach Venue', '_id' => 'pool-beach'],
                ['name' => 'Special Event', '_id' => 'special-event'],
            ]);
        }
    }
}
