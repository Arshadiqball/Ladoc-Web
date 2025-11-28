<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Log;

class VenueController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    public function index(Request $request)
    {
        $endpoint = config('services.node_api.api_urls.getVenueLists'); // 'public/venue/getVenueList'

        try {
            // Build payload from request filters
            $payload = [
                'page' => (string) $request->input('page', 1),
                'limit' => (string) $request->input('limit', 10),
                'search' => $request->input('search', ''),
                'location' => $request->input('location', '')
            ];

            // Ensure location is empty string if not provided
            if (empty($payload['location'])) {
                $payload['location'] = '';
            }

            Log::info('Fetching venues with filters', [
                'endpoint' => $endpoint,
                'payload' => $payload
            ]);

            // Make API call without token (public endpoint)
            $response = $this->nodeApi->post($endpoint, $payload);

            // Validate response structure
            if (!isset($response['data']['venues']) || !isset($response['data']['totalRecords'])) {
                Log::warning('Invalid response structure from API', ['response' => $response]);
                throw new \Exception('Invalid response from venues API');
            }

            $venues = collect($response['data']['venues'] ?? []);
            $totalRecords = $response['data']['totalRecords'] ?? 0;

            // Calculate pagination data
            $currentPage = (int) $request->input('page', 1);
            $perPage = (int) $request->input('limit', 10);
            $totalPages = ceil($totalRecords / $perPage);

            return view('pages.venues.index', [
                'venues' => $venues,
                'currentPage' => $currentPage,
                'perPage' => $perPage,
                'totalPages' => $totalPages,
                'totalRecords' => $totalRecords,
                'hasMorePages' => $currentPage < $totalPages,
                'hasPreviousPages' => $currentPage > 1,
                'searchTerm' => $request->input('search', ''),
                'selectedLocation' => $request->input('location', '')
            ]);
        } catch (\Exception $e) {
            Log::error('VenueController@index Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('pages.venues.index', [
                'venues' => collect([]),
                'currentPage' => 1,
                'perPage' => 10,
                'totalPages' => 0,
                'totalRecords' => 0,
                'hasMorePages' => false,
                'hasPreviousPages' => false,
                'searchTerm' => $request->input('search', ''),
                'selectedLocation' => $request->input('location', '')
            ])->with('error', 'Unable to load venues at the moment.');
        }
    }

    public function show($id)
    {
        $endpoint = config('services.node_api.api_urls.getVenueDetails');

        try {
            $payload = ['_id' => $id];
            Log::info('Fetching venue details', $payload);

            // Public endpoint, no token needed
            $response = $this->nodeApi->post($endpoint, $payload);

            $venue = $response['data']['venue'] ?? null;
            if (!$venue) {
                Log::warning('Venue not found', ['_id' => $id]);
                return redirect()->route('venues.index')->with('error', 'Venue not found.');
            }

            return view('pages.venues.show', [
                'venue' => $venue,
            ]);
        } catch (\Exception $e) {
            Log::error('VenueController@show Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('venues.index')->with('error', 'Unable to fetch venue details.');
        }
    }

    public function nameList(Request $request)
    {
        $endpoint = config('services.node_api.api_urls.getVenueNameList');

        try {
            Log::info('Fetching venue names');

            // Public endpoint
            $response = $this->nodeApi->post($endpoint, []);

            $venues = collect($response['data']['venues'] ?? []);

            return response()->json([
                'success' => true,
                'venues' => $venues
            ]);
        } catch (\Exception $e) {
            Log::error('VenueController@nameList Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'venues' => [],
                'message' => 'Unable to fetch venue names.'
            ], 500);
        }
    }

    public function indexingList(Request $request)
    {
        $endpoint = config('services.node_api.api_urls.venueIndexingList');

        try {
            $payload = [
                'page' => (string) $request->input('page', 1),
                'limit' => (string) $request->input('limit', 10),
                'search' => $request->input('search', '')
            ];

            Log::info('Fetching venue indexing list', $payload);

            // Public endpoint
            $response = $this->nodeApi->post($endpoint, $payload);

            $venues = collect($response['data']['data'] ?? []);
            $totalRecords = $response['data']['total_data'] ?? 0;

            $currentPage = (int) $request->input('page', 1);
            $perPage = (int) $request->input('limit', 10);
            $totalPages = ceil($totalRecords / $perPage);

            return view('pages.venues.indexing', [
                'venues' => $venues,
                'currentPage' => $currentPage,
                'perPage' => $perPage,
                'totalPages' => $totalPages,
                'totalRecords' => $totalRecords,
                'hasMorePages' => $currentPage < $totalPages,
                'hasPreviousPages' => $currentPage > 1,
                'searchTerm' => $request->input('search', '')
            ]);
        } catch (\Exception $e) {
            Log::error('VenueController@indexingList Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('pages.venues.indexing', [
                'venues' => collect([]),
                'currentPage' => 1,
                'perPage' => 10,
                'totalPages' => 0,
                'totalRecords' => 0,
                'hasMorePages' => false,
                'hasPreviousPages' => false,
                'searchTerm' => $request->input('search', '')
            ])->with('error', 'Unable to load venues for indexing.');
        }
    }
}
