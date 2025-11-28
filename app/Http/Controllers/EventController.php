<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }


    /**
     * Display a listing of events
     */

    // search work on this
    // { event_name: { $regex: search, $options: "i" } },
    //             { event_location: { $regex: search, $options: "i" } },
    //             { venueName: { $regex: search, $options: "i" } }
    public function index(Request $request)
    {
        // No token required since authentication is removed from the API
        $endpoint = config('services.node_api.api_urls.homeEventListing'); // 'public/events/home-events-listing'

        try {
            // Build payload from request filters
            $payload = [
                'page' => (string) $request->input('page', 1),
                'limit' => (string) $request->input('limit', 10),
                'filter' => $request->input('category', ''),
                'search' => $request->input('search', ''),
                'date' => $request->input('date', '')
            ];

            // Ensure filter is empty string if not provided
            if (empty($payload['filter'])) {
                $payload['filter'] = '';
            }

            // Log the payload for debugging
            Log::info('Fetching events with filters', [
                'endpoint' => $endpoint,
                'payload' => $payload
            ]);

            // Make API call without token
            $response = $this->nodeApi->post($endpoint, $payload);

            // Validate response structure
            if (!isset($response['data']['events']) || !isset($response['totalRecords'])) {
                Log::warning('Invalid response structure from API', ['response' => $response]);
                throw new \Exception('Invalid response from events API');
            }

            $events = collect($response['data']['events'] ?? []);
            $totalRecords = $response['totalRecords'] ?? 0;

            // Calculate pagination data
            $currentPage = (int) $request->input('page', 1);
            $perPage = (int) $request->input('limit', 10);
            $totalPages = ceil($totalRecords / $perPage);

            // Get categories for filter
            $categories = $this->getCategories();

            // Group events by date for display (like Flutter app)
            $groupedEvents = $events->groupBy(function ($event) {
                return \Carbon\Carbon::parse($event['event_date'])->format('d M, Y');
            });

            return view('pages.events.index', [
                'events' => $events,
                'categories' => $categories,
                'groupedEvents' => $groupedEvents,
                'currentPage' => $currentPage,
                'perPage' => $perPage,
                'totalPages' => $totalPages,
                'totalRecords' => $totalRecords,
                'hasMorePages' => $currentPage < $totalPages,
                'hasPreviousPages' => $currentPage > 1,
                'selectedCategory' => $request->input('category', ''),
                'selectedDate' => $request->input('date', ''),
                'searchTerm' => $request->input('search', '')
            ]);
        } catch (\Exception $e) {
            Log::error('EventController@index Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('pages.events.index', [
                'events' => collect([]),
                'categories' => collect([]),
                'groupedEvents' => collect([]),
                'currentPage' => 1,
                'perPage' => 10,
                'totalPages' => 0,
                'totalRecords' => 0,
                'hasMorePages' => false,
                'hasPreviousPages' => false
            ])->with('error', 'Unable to load events at the moment.');
        }
    }


    /**
     * Display the specified event by slug or ID
     */
    public function show(Request $request, $identifier)
    {

        $token = session('node_token');
        // && !empty($token)
        if (!$token) {
            $endpoint = config('services.node_api.api_urls.getEventById');
        }else{

            $endpoint = config('services.node_api.api_urls.eventDetails');
        }
        try {
            $payload = [
                'event_id' => $identifier,
            ];

            Log::info('Fetching event details', ['event_id' => $identifier, 'has_token' => !empty($token)]);

            $response = $this->nodeApi->post($endpoint, $payload, $token);

            if (!isset($response['data']) || empty($response['data'])) {
                Log::warning('Event not found', ['event_id' => $identifier]);
                return redirect()->route('events.index')->with('error', 'Event not found.');
            }

            $event = $response['data'];

            // Fetch related events (same venue or category)
            $relatedEvents = $this->getRelatedEvents($token, $event);

            return view('pages.events.show', [
                'event' => $event,
                'relatedEvents' => $relatedEvents,
            ]);
        } catch (\Exception $e) {
            Log::error('EventController@show Error: ' . $e->getMessage());
            return redirect()->route('events.index')->with('error', 'Unable to load event details.');
        }
    }

    protected function getEventDetails(string $eventId, ?string $token = null): ?array
    {
        try {
            // Use session token if not provided
            if (!$token) {
                $token = session('node_token');
            }

            $endpoint = config('services.node_api.api_urls.eventDetails');

            Log::info('Fetching event details', [
                'event_id' => $eventId,
                'has_token' => !empty($token)
            ]);

            $response = $this->nodeApi->post($endpoint, [
                'event_id' => $eventId,
            ], $token);

            if (!isset($response['data']) || empty($response['data'])) {
                Log::warning('Event details not found', [
                    'event_id' => $eventId,
                    'response' => $response
                ]);
                return null;
            }

            Log::info('Event details retrieved successfully', [
                'event_id' => $eventId,
                'event_name' => $response['data']['event_name'] ?? 'N/A',
                'venue_id' => $response['data']['venue_id'] ?? 'N/A'
            ]);

            return $response['data'];
        } catch (\Exception $e) {
            Log::error('Error fetching event details', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }
    /**
     * Apply for an event (requires authentication)
     */
    public function apply(Request $request, $id)
    {
        // Check if user is logged in
        if (!session('node_token')) {
            return redirect()->route('member.login')
                ->with('info', 'Please login to apply for this event.');
        }

        $token = session('node_token');
        $user = member();

        // Check if user profile is complete
        if (!$this->isProfileComplete($user)) {
            return redirect()->route('user.profile')
                ->with('error', 'Please complete your profile before applying to events.');
        }

        $endpoint = config('services.node_api.api_urls.signMeUp');

        try {

            // First, get event details to extract venue_id
            $eventDetails = $this->getEventDetails($id, $token);

            if (!$eventDetails) {
                throw new \Exception('Event not found');
            }

            $venueId = $eventDetails['venue_id'] ?? null;

            if (!$venueId) {
                throw new \Exception('Venue information not found for this event');
            }
            // dd($eventDetails,$venueId);
            $payload = [
                'user_id' => $user['_id'] ?? 'unknown',
                'event_id' => $id,
                'venue_id' => $venueId,
            ];

            Log::info('Applying to event', [
                'user_id' => $user['_id'] ?? 'unknown',
                'event_id' => $id
            ]);
            // dd($endpoint);
            $response = $this->nodeApi->post($endpoint, $payload, $token);
            // dd($response);
            // Handle ResponseCode 0 (already signed up) or 1 (success)
            if (isset($response['ResponseCode']) && in_array($response['ResponseCode'], [0, 1, 200])) {
                $isAlreadySignedUp = $response['ResponseCode'] == 0;

                return response()->json([
                    'success' => true,
                    'message' => $response['ResponseMsg'] ?? ($isAlreadySignedUp ?
                        'You are already signed up for this event.' :
                        'Your application is pending. You will be notified if you are approved.'),
                    'data' => $response['data'] ?? null,
                    'already_signed_up' => $isAlreadySignedUp
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $response['ResponseMsg'] ?? 'Failed to submit application. Please try again.'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('EventController@apply Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while applying. Please try again later.'
            ], 500);
        }
    }

    /**
     * Display events by category
     */
    public function byCategory(Request $request, $categorySlug)
    {
        // Convert slug to category name (you may need to adjust this mapping)
        $categoryMap = [
            'breakfast' => 'Breakfast',
            'lunch' => 'Lunch',
            'dinner' => 'Dinner',
            'brunch' => 'Brunch',
            'club' => 'Club',
            'pool-beach' => 'Pool and Beach Venue',
            'special-event' => 'Special Event',
        ];

        $categoryName = $categoryMap[$categorySlug] ?? ucwords(str_replace('-', ' ', $categorySlug));

        // Redirect to index with category filter
        return redirect()->route('events.index', ['category' => $categoryName]);
    }

    /**
     * Apply for event with guests
     */
    public function applyWithGuests(Request $request, $id)
    {
        if (!session('node_token')) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to apply for events.'
            ], 401);
        }

        $token = session('node_token');
        $user = member();

        // Check if user profile is complete
        if (!$this->isProfileComplete($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete your profile before applying to events.'
            ], 400);
        }

        // Validate request
        $request->validate([
            'guests' => 'required|array|min:1|max:5',
            'guests.*.name' => 'required|string|max:255',
            'guests.*.instagram_handler' => 'required|string|max:100',
        ]);

        $endpoint = config('services.node_api.api_urls.signMeUp');

        try {
                        // First, get event details to extract venue_id
            $eventDetails = $this->getEventDetails($id, $token);

            if (!$eventDetails) {
                throw new \Exception('Event not found');
            }

            $venueId = $eventDetails['venue_id'] ?? null;

            if (!$venueId) {
                throw new \Exception('Venue information not found for this event');
            }

            // Format guests array to match backend schema exactly
            // Backend expects: [{ name: "...", instagram_handler: "...", followers: "" }]
            $formattedGuests = array_map(function ($guest) {
                return [
                    'name' => trim($guest['name']),
                    'instagram_handler' => ltrim(trim($guest['instagram_handler']), '@'), // Remove @ if present
                    'followers' => '' // Optional field, send empty string
                ];
            }, $request->guests);

            // Build payload matching backend schema exactly
            $payload = [
                'user_id' => $user['_id'], // Required: ObjectId
                'event_id' => $id, // Required: ObjectId
                'venue_id' => $venueId, // Required: ObjectId
                'guest' => $formattedGuests, // Optional: Array of guest objects (singular 'guest')
            ];

            Log::info('Applying to event with guests', [
                'user_id' => $user['_id'] ?? 'unknown',
                'event_id' => $id,
                'venue_id' => $venueId,
                'guest_count' => count($formattedGuests),
                'payload' => $payload
            ]);

            $response = $this->nodeApi->post($endpoint, $payload, $token);

            Log::info('Apply with guests response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null,
                'full_response' => $response
            ]);

            // Handle different response codes based on backend
            if (isset($response['ResponseCode'])) {
                $code = $response['ResponseCode'];

                // Success: ResponseCode = 1
                if ($code == 1) {
                    return response()->json([
                        'success' => true,
                        'message' => $response['ResponseMsg'] ?? 'Your application with guests is pending. You will be notified if you are approved.',
                        'data' => $response['data'] ?? null
                    ]);
                }

                // Already signed up: ResponseCode = 0 with 'already_attend' message
                if ($code == 0) {
                    $message = $response['ResponseMsg'] ?? '';

                    // Check if it's "already_attend" or other error
                    if (strpos($message, 'already') !== false) {
                        return response()->json([
                            'success' => true,
                            'message' => $message,
                            'already_signed_up' => true
                        ]);
                    }

                    // Other errors with code 0
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 400);
                }

                // Event full: ResponseCode = 3
                if ($code == 3) {
                    return response()->json([
                        'success' => false,
                        'message' => $response['ResponseMsg'] ?? 'This event is fully booked.'
                    ], 400);
                }

                // Event not found: ResponseCode = 4
                if ($code == 4) {
                    return response()->json([
                        'success' => false,
                        'message' => $response['ResponseMsg'] ?? 'Event not found.'
                    ], 404);
                }

                // Registration not open yet: ResponseCode = 77
                if ($code == 77) {
                    return response()->json([
                        'success' => false,
                        'message' => $response['ResponseMsg'] ?? 'Registration is not open yet.'
                    ], 400);
                }

                // Any other error code
                return response()->json([
                    'success' => false,
                    'message' => $response['ResponseMsg'] ?? 'Failed to submit application.'
                ], 400);
            }

            // No ResponseCode in response
            return response()->json([
                'success' => false,
                'message' => 'Unexpected response from server.'
            ], 500);
        } catch (\Exception $e) {
            Log::error('EventController@applyWithGuests Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while applying. Please try again later.'
            ], 500);
        }
    }


    /**
     * Unregister from an event
     * Matches: unregisterEvent API
     */
    public function unregister(Request $request, $id)
    {
        if (!session('node_token')) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first.'
            ], 401);
        }

        $token = session('node_token');
        $endpoint = config('services.node_api.api_urls.unRegisterEvent');
        $user = member();

        try {
            $payload = [
                'event_id' => $id,
                'user_id' => $user['_id'] ?? 'unknown',
            ];

            Log::info('Unregistering from event', [
                'user_id' => member()['_id'] ?? 'unknown',
                'event_id' => $id
            ]);

            $response = $this->nodeApi->post($endpoint, $payload, $token);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return response()->json([
                    'success' => true,
                    'message' => $response['ResponseMsg'] ?? 'Successfully unregistered from event.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $response['ResponseMsg'] ?? 'Failed to unregister.'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('EventController@unregister Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again later.'
            ], 500);
        }
    }

    /**
     * Search events
     */
    public function search(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'category' => 'nullable|string',
            'date' => 'nullable|date',
        ]);

        // Redirect to index with search parameters
        return redirect()->route('events.index', $request->only(['search', 'category', 'date']));
    }

    /**
     * Get related events based on venue or category
     */
    private function getRelatedEvents($token, $event, $limit = 6)
    {
        try {
            $user = member();
            $userType = $user['user_type'] ?? 'member';
            $endpoint = config('services.node_api.api_urls.homeEvent');

            // First, try to get events from same category
            $payload = [
                'page' => '1',
                'limit' => (string)($limit + 1), // Get one extra to exclude current
                'filter' => $event['category'] ?? '',
                'search' => '',
            ];

            $response = $this->nodeApi->post($endpoint, $payload, $token);
            $events = collect($response['data']['events'] ?? []);

            // Filter out current event
            $events = $events->filter(function ($item) use ($event) {
                return ($item['_id'] ?? '') != ($event['_id'] ?? '');
            });

            // If we don't have enough events, get more from same venue
            if ($events->count() < $limit && isset($event['venue_id'])) {
                $venuePayload = [
                    'page' => '1',
                    'limit' => (string)$limit,
                    'filter' => '',
                    'search' => '',
                    'date' => '',
                ];

                $venueResponse = $this->nodeApi->post($endpoint, $venuePayload, $token);
                $venueEvents = collect($venueResponse['data']['events'] ?? [])
                    ->filter(function ($item) use ($event) {
                        return ($item['venue_id'] ?? '') === ($event['venue_id'] ?? '')
                            && ($item['_id'] ?? '') !== ($event['_id'] ?? '');
                    });

                $events = $events->merge($venueEvents)->unique('_id');
            }

            return $events->take($limit);
        } catch (\Exception $e) {
            Log::error('Error fetching related events: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Check if user profile is complete
     */
    private function isProfileComplete($user)
    {
        if (!$user) {
            return false;
        }

        // Check required fields based on user type
        if (($user['user_type'] ?? '') === 'member') {
            return !empty($user['user_name'])
                && !empty($user['email'])
                && !empty($user['phone'])
                && !empty($user['instagram_handler']);
        }

        if (($user['user_type'] ?? '') === 'venue') {
            return !empty($user['company_name'])
                && !empty($user['email'])
                && !empty($user['phone']);
        }

        return false;
    }

    /**
     * Get events by date (for calendar view)
     */
    public function byDate(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        return redirect()->route('events.index', [
            'date' => $request->date,
        ]);
    }
    /**
     * Get categories list
     */
    private function getCategories($token = null)
    {
        try {
            // If you have a categories endpoint
            $endpoint = config('services.node_api.api_urls.categories');
            $response = $this->nodeApi->post($endpoint, [], $token);

            return collect($response['data'] ?? []);
        } catch (\Exception $e) {
            Log::warning('Error fetching categories: ' . $e->getMessage());

            // Return default categories if API fails
            return collect([
                ['name' => 'Breakfast', 'slug' => 'breakfast'],
                ['name' => 'Lunch', 'slug' => 'lunch'],
                ['name' => 'Dinner', 'slug' => 'dinner'],
                ['name' => 'Brunch', 'slug' => 'brunch'],
                ['name' => 'Club', 'slug' => 'club'],
                ['name' => 'Pool and Beach Venue', 'slug' => 'pool-beach'],
                ['name' => 'Special Event', 'slug' => 'special-event'],
            ]);
        }
    }


    /**
     * Get upcoming events for homepage
     */
    public function upcoming(Request $request, $limit = 6)
    {
        $token = session('node_token');
        $endpoint = config('services.node_api.api_urls.homeEvent');

        try {
            $payload = [
                'page' => '1',
                'limit' => (string)$limit,
                'filter' => '',
                'search' => '',
                'date' => '',
            ];

            $response = $this->nodeApi->post($endpoint, $payload, $token);
            $events = collect($response['data']['events'] ?? [])->take($limit);

            return $events;
        } catch (\Exception $e) {
            Log::error('Error fetching upcoming events: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Get featured events
     */
    public function featured(Request $request, $limit = 3)
    {
        // You can implement featured logic here
        // For now, just return upcoming events
        return $this->upcoming($request, $limit);
    }

    /**
     * Get events by date range
     */
    public function byDateRange(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Implement date range filtering
        // This would require an endpoint that supports date range

        return redirect()->route('events.index', [
            'date' => $request->start_date,
        ]);
    }
}
