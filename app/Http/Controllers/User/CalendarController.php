<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CalendarController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    /**
     * Calendar page view
     */
    public function index()
    {
        return view('pages.user.calendar');
    }

    /**
     * Fetch calendar events (AJAX)
     */
    public function fetchEvents(Request $request)
    {
        $token = session('node_token');
        $endpoint = config('services.node_api.api_urls.homeEvent');

        try {
            // Get date range from request (not used by homeEvent API, but kept for future use)
            $startDate = $request->input('start');
            $endDate = $request->input('end');

            Log::info('Fetching calendar events', [
                'start' => $startDate,
                'end' => $endDate
            ]);

            // The homeEvent API doesn't accept date range, so we pass empty values
            $payload = [
                'page' => '',
                'limit' => '',
                'filter' => '',
                'search' => '',
                'date' => '',
            ];

            $response = $this->nodeApi->post($endpoint, $payload, $token);

            Log::info('Calendar API Response', ['response' => $response]);

            // Get events from response
            $events = $response['data']['events'] ?? [];

            Log::info('Raw events count', ['count' => count($events)]);

            // Transform events to FullCalendar format
            $calendarEvents = collect($events)->map(function ($event) {
                try {
                    // Parse dates - API returns ISO format dates
                    $eventDate = $event['event_date'] ?? null;
                    $startTime = $event['start_time'] ?? $eventDate;
                    $endTime = $event['end_time'] ?? null;

                    if (!$eventDate) {
                        Log::warning('Event without date', ['event' => $event]);
                        return null;
                    }

                    // Parse the ISO date strings
                    $start = Carbon::parse($startTime)->toIso8601String();
                    $end = $endTime ? Carbon::parse($endTime)->toIso8601String() : $start;

                    Log::info('Event parsed', [
                        'name' => $event['event_name'] ?? 'Unknown',
                        'start' => $start,
                        'end' => $end
                    ]);

                    return [
                        'id' => $event['_id'] ?? uniqid(),
                        'title' => $event['event_name'] ?? 'Untitled Event',
                        'start' => $start,
                        'end' => $end,
                        'allDay' => false,
                        'extendedProps' => [
                            'venue' => $event['venueName'] ?? 'Unknown Venue',
                            'status' => $event['show_status'] ?? 'Pending',
                            'location' => $event['event_location'] ?? '',
                            'category' => $event['category'] ?? '',
                            'eventId' => $event['_id'] ?? '',
                            'isInvited' => $event['isInvited'] ?? false,
                            'isAlreadyGuest' => $event['isAlreadyGuest'] ?? false,
                            'is_event_full' => $event['is_event_full'] ?? false,
                        ],
                    ];
                } catch (\Exception $e) {
                    Log::error('Error transforming event', [
                        'error' => $e->getMessage(),
                        'event' => $event
                    ]);
                    return null;
                }
            })->filter()->values()->toArray(); // Remove null values and reindex

            Log::info('Transformed calendar events', [
                'count' => count($calendarEvents),
                'sample' => count($calendarEvents) > 0 ? $calendarEvents[0] : null
            ]);

            return response()->json([
                'success' => true,
                'data' => $calendarEvents,
                'total' => count($calendarEvents)
            ]);
        } catch (\Exception $e) {
            Log::error('CalendarController@fetchEvents Error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch events: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }
}
