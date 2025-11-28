<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class UserAccountController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    /**
     * Show user dashboard
     */
    public function index(Request $request)
    {
        $user = member();
        $token = session('node_token');
        $endpoint = config('services.node_api.api_urls.homeEvent');

        try {
            // Get pagination parameters
            $currentPage = $request->input('page', 1);
            $perPage = $request->input('limit', 10); // Changed from 1000 to 10 for better UX

            $payload = [
                'page'   => (string)$currentPage,
                'limit'  => (string)$perPage,
                'filter' => $request->input('filter', ''),
                'search' => $request->input('search', ''),
                'date'   => $request->input('date', ''),
            ];

            Log::info('Fetching events for dashboard', $payload);

            $response = $this->nodeApi->post($endpoint, $payload, $token);
            $events = $response['data']['events'] ?? [];
            $totalRecords = $response['totalRecords'] ?? 0;

            // Calculate pagination data
            $totalPages = ceil($totalRecords / $perPage);
            $hasMorePages = $currentPage < $totalPages;
            $hasPreviousPages = $currentPage > 1;

            $upcomingEvents = collect($events);

            Log::info('Dashboard events loaded', [
                'total' => $totalRecords,
                'current_page' => $currentPage,
                'per_page' => $perPage,
                'total_pages' => $totalPages
            ]);

            return view('pages.user.account', [
                'user' => $user,
                'upcomingEvents' => $upcomingEvents,
                'events' => $events,
                'totalRecords' => $totalRecords,
                'currentPage' => $currentPage,
                'perPage' => $perPage,
                'totalPages' => $totalPages,
                'hasMorePages' => $hasMorePages,
                'hasPreviousPages' => $hasPreviousPages,
            ]);
        } catch (\Exception $e) {
            Log::error('UserAccountController@index Error: ' . $e->getMessage());

            return view('pages.user.account', [
                'user' => member(),
                'upcomingEvents' => collect([]),
                'events' => [],
                'totalRecords' => 0,
                'currentPage' => 1,
                'perPage' => 10,
                'totalPages' => 0,
                'hasMorePages' => false,
                'hasPreviousPages' => false,
            ])->with(['error' => 'Unable to load account data at the moment.']);
        }
    }

    /**
     * Show user profile page
     */
    public function profile()
    {
        $token = session('node_token');

        try {
            // Always refresh user data from API to get latest information
            $this->refreshUserSession($token);

            // Get fresh user data from session
            $user = member();
            // Fetch occupations list
            $occupations = $this->getOccupationList($token);

            // Fetch countries and nationalities from static data
            $countries = $this->getCountriesList();
            $nationalities = $this->getNationalitiesList();

            // dd($occupations);
            return view('pages.user.profile', [
                'user' => $user,
                'occupations' => $occupations,
                'countries' => $countries,
                'nationalities' => $nationalities,
            ]);
        } catch (\Exception $e) {
            Log::error('UserAccountController@profile Error: ' . $e->getMessage());

            return view('pages.user.profile', [
                'user' => member(),
                'occupations' => [],
                'countries' => [],
                'nationalities' => [],
            ])->with(['error' => 'Unable to load profile data at the moment.']);
        }
    }

    /**
     * Get occupation list from API
     */
    private function getOccupationList($token, $mainOccupationId = null)
    {
        try {
            $endpoint = config('services.node_api.api_urls.occupationList');
            $payload = [];

            if ($mainOccupationId) {
                $payload['main_occupation_id'] = $mainOccupationId;
                $payload['page'] = '1';
                $payload['limit'] = '200';
            }

            $response = $this->nodeApi->post($endpoint, $payload, $token);
            // dd(isset($response['ResponseCode']) && $response['ResponseCode'] == 200, $response);
            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 200) {
                return $response['data']['occupationList'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching occupations: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get countries list (static for now)
     */
    private function getCountriesList()
    {
        return [
            ['code' => 'ae', 'name' => 'United Arab Emirates'],
            ['code' => 'us', 'name' => 'United States'],
            ['code' => 'gb', 'name' => 'United Kingdom'],
            ['code' => 'sa', 'name' => 'Saudi Arabia'],
            ['code' => 'in', 'name' => 'India'],
            ['code' => 'pk', 'name' => 'Pakistan'],
            ['code' => 'eg', 'name' => 'Egypt'],
            ['code' => 'au', 'name' => 'Australia'],
            ['code' => 'ca', 'name' => 'Canada'],
            ['code' => 'fr', 'name' => 'France'],
            ['code' => 'de', 'name' => 'Germany'],
            ['code' => 'it', 'name' => 'Italy'],
            ['code' => 'es', 'name' => 'Spain'],
            ['code' => 'nl', 'name' => 'Netherlands'],
            ['code' => 'ch', 'name' => 'Switzerland'],
        ];
    }

    /**
     * Get nationalities list (static)
     */
    private function getNationalitiesList()
    {
        return [
            'Afghan',
            'Albanian',
            'Algerian',
            'American',
            'Argentinian',
            'Australian',
            'Austrian',
            'Bangladeshi',
            'Belgian',
            'Brazilian',
            'British',
            'Canadian',
            'Chinese',
            'Colombian',
            'Cuban',
            'Czech',
            'Danish',
            'Dutch',
            'Egyptian',
            'Emirati',
            'Filipino',
            'Finnish',
            'French',
            'German',
            'Greek',
            'Indian',
            'Indonesian',
            'Iranian',
            'Iraqi',
            'Irish',
            'Italian',
            'Japanese',
            'Jordanian',
            'Korean',
            'Lebanese',
            'Malaysian',
            'Mexican',
            'Moroccan',
            'Nigerian',
            'Norwegian',
            'Pakistani',
            'Palestinian',
            'Polish',
            'Portuguese',
            'Romanian',
            'Russian',
            'Saudi',
            'Scottish',
            'Spanish',
            'Swedish',
            'Swiss',
            'Syrian',
            'Thai',
            'Turkish',
            'Ukrainian',
        ];
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = member();
        $token = session('node_token');
        $endpoint = config('services.node_api.api_urls.userUpdateProfile');

        // Validation rules
        $rules = [
            'user_name' => 'required|string|max:255',
            'email' => 'required|email',
            'ccode' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'dob' => 'nullable|date',
            'main_occupation' => 'nullable|string',
            'occupation' => 'nullable|string',
            'country' => 'nullable|string',
            'nationality' => 'nullable|string',
            'instagram_handler' => 'nullable|string|max:100',
            'followers' => 'nullable|integer|min:0',
            'otp' => 'nullable|string|size:4',
        ];

        // Member specific validation
        if ($user['user_type'] == 'member') {
            $rules['last_name'] = 'nullable|string|max:255';
        }

        // Venue specific validation
        if ($user['user_type'] === 'venue') {
            $rules = array_merge($rules, [
                'company_name' => 'required|string|max:255',
                'number_of_venues' => 'nullable|integer|min:1',
                'venue_location' => 'nullable|string|max:255',
                'website' => 'nullable|url|max:255',
                'google_review_link' => 'nullable|url',
                'lat' => 'nullable|numeric',
                'long' => 'nullable|numeric',
                'description' => 'nullable|string|max:1000',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Get the endpoint path and build full URL
            $endpointPath = config('services.node_api.api_urls.userUpdateProfile');
            $baseUrl = rtrim(config('services.node_api.base_url'), '/');
            $fullUrl = $baseUrl . '/' . ltrim($endpointPath, '/');

            Log::info('Updating user profile', [
                'user_id' => $user['_id'],
                'url' => $fullUrl
            ]);
            // Use Guzzle for multipart upload (same as mobile app)
            $client = new \GuzzleHttp\Client([
                'base_uri' => config('services.node_api.base_url'),
                'timeout' => 60,
                'connect_timeout' => 30,
                'verify' => false, // For development only
            ]);

            $multipart = [];

            // Add user_id and user_type
            $multipart[] = [
                'name' => 'user_id',
                'contents' => $user['_id']
            ];

            $multipart[] = [
                'name' => 'user_type',
                'contents' => strtolower($user['user_type'])
            ];

            // Common fields for both member and venue
            $commonFields = [
                'user_name' => $request->user_name,
                'email' => $request->email,
                'ccode' => $request->ccode,
                'phone' => $request->phone,
                'country' => $request->country,
                'instagram_handler' => $request->instagram_handler,
                'followers' => $request->followers,
            ];

            // Add OTP if email or phone changed
            if ($request->has('otp') && !empty($request->otp)) {
                $commonFields['otp'] = $request->otp;
            }

            // Member specific fields
            if ($user['user_type'] == 'member') {
                $commonFields['last_name'] = $request->last_name;
                $commonFields['dob'] = $request->dob;
                $commonFields['occupation'] = $request->occupation; // Sub-occupation ID
                $commonFields['main_occupation'] = $request->main_occupation; // Main occupation ID
                $commonFields['nationality'] = $request->nationality;
                $commonFields['is_instagram_access'] = $request->has('is_instagram_access') ? 'true' : 'false';
            }

            // Venue specific fields
            if ($user['user_type'] === 'venue') {
                $commonFields['company_name'] = $request->company_name;
                $commonFields['number_of_venues'] = $request->number_of_venues;
                $commonFields['venue_location'] = $request->venue_location;
                $commonFields['website'] = $request->website;
                $commonFields['google_review_link'] = $request->google_review_link;
                $commonFields['lat'] = $request->lat;
                $commonFields['long'] = $request->long;
                $commonFields['description'] = $request->description;

                // Handle deleted images
                if ($request->has('deleted_images') && !empty($request->deleted_images)) {
                    $deletedImages = json_decode($request->deleted_images, true);
                    if (is_array($deletedImages)) {
                        foreach ($deletedImages as $imageId) {
                            $multipart[] = [
                                'name' => 'deleted_images[]',
                                'contents' => $imageId
                            ];
                        }
                    }
                }

                // Handle what we offer
                if ($request->has('what_we_offer') && !empty($request->what_we_offer)) {
                    $whatWeOffer = json_decode($request->what_we_offer, true);
                    if (is_array($whatWeOffer)) {
                        foreach ($whatWeOffer as $offer) {
                            $multipart[] = [
                                'name' => 'what_we_offer[]',
                                'contents' => $offer
                            ];
                        }
                    }
                }
            }

            // Add all common fields to multipart
            foreach ($commonFields as $key => $value) {
                if ($value !== null && $value !== '') {
                    $multipart[] = [
                        'name' => $key,
                        'contents' => $value
                    ];
                }
            }

            // Add profile image if uploaded
            if ($request->hasFile('profile')) {
                $multipart[] = [
                    'name' => 'profile',
                    'contents' => fopen($request->file('profile')->getRealPath(), 'r'),
                    'filename' => $request->file('profile')->getClientOriginalName(),
                    'headers' => [
                        'Content-Type' => $request->file('profile')->getMimeType()
                    ]
                ];
            }

            // Add venue images if uploaded (for venue type)
            if ($user['user_type'] === 'venue' && $request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $multipart[] = [
                        'name' => 'images',
                        'contents' => fopen($image->getRealPath(), 'r'),
                        'filename' => $image->getClientOriginalName(),
                        'headers' => [
                            'Content-Type' => $image->getMimeType()
                        ]
                    ];
                }
            }

            // Log the multipart data for debugging
            Log::info('Profile Update Multipart Data:', [
                'user_id' => $user['_id'],
                'fields' => array_column($multipart, 'name')
            ]);

            // Make API request
            $response = $client->post($endpoint, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                    'versioncode' => '26',
                    'devicetype' => 'android',
                ],
                'multipart' => $multipart,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            Log::info('Profile Update API Response:', $result);

            if (isset($result['ResponseCode']) && $result['ResponseCode'] == 1) {

                // Update session with new user data
                if (isset($result['data'])) {
                    session(['node_user' => $result['data']]);
                    Log::info('Session updated with new user data', [
                        'user_id' => $result['data']['_id'] ?? null
                    ]);
                }

                // If session update didn't work, fetch fresh user data
                if (!isset($result['data'])) {
                    $this->refreshUserSession($token);
                }

                return redirect()->route('user.profile')->with('success', $result['ResponseMsg'] ?? 'Profile updated successfully!');
            } else {
                return back()
                    ->withInput()
                    ->with('error', $result['ResponseMsg'] ?? 'Failed to update profile.');
            }
        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            Log::error('UserAccountController@updateProfile Connection Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Connection timeout. Please try again.');
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            Log::error('UserAccountController@updateProfile Request Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            if ($e->hasResponse()) {
                $errorBody = $e->getResponse()->getBody()->getContents();
                Log::error('API Error Response: ' . $errorBody);

                $errorData = json_decode($errorBody, true);
                if ($errorData && isset($errorData['ResponseMsg'])) {
                    return back()
                        ->withInput()
                        ->with('error', $errorData['ResponseMsg']);
                }
            }

            return back()
                ->withInput()
                ->with('error', 'Request failed. Please try again.');
        } catch (\Exception $e) {
            Log::error('UserAccountController@updateProfile Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred while updating profile. Please try again.');
        }
    }

    /**
     * Refresh user session data from API
     */
    private function refreshUserSession($token)
    {
        try {
            $endpoint = config('services.node_api.api_urls.userDetails');
            $user = member();

            $payload = [
                'user_id' => $user['_id']
            ];

            Log::info('Refreshing user session data', [
                'user_id' => $user['_id']
            ]);

            $response = $this->nodeApi->post($endpoint, $payload, $token);
            // dd("HHHH___",$response);
            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1 && isset($response['data'])) {
                session(['node_user' => $response['data']]);
                Log::info('User session refreshed successfully');
                return true;
            }

            Log::warning('Failed to refresh user session', [
                'response' => $response
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('Error refreshing user session', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Show change password page
     */
    public function changePassword()
    {
        return view('pages.user.change-password');
    }

    /**
     * Update user password
     */
    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $user = member();
        $token = session('node_token');
        $endpoint = config('services.node_api.api_urls.userChangePassword');

        // Validation
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Current password is required.',
            'new_password.required' => 'New password is required.',
            'new_password.min' => 'New password must be at least 8 characters.',
            'new_password.confirmed' => 'New password confirmation does not match.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Build payload matching backend expectations
            $payload = [
                'user_id' => $user['_id'],
                'old_password' => md5($request->current_password),
                'new_password' => md5($request->new_password),
            ];

            Log::info('Changing password', [
                'user_id' => $user['_id'],
            ]);

            $response = $this->nodeApi->post($endpoint, $payload, $token);

            Log::info('Change password response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null
            ]);

            // Handle response codes
            if (isset($response['ResponseCode'])) {
                $code = $response['ResponseCode'];

                // Success: ResponseCode = 1
                if ($code == 1) {
                    return back()->with('success', $response['ResponseMsg'] ?? 'Password changed successfully!');
                }

                // Error: ResponseCode = 0
                if ($code == 0) {
                    $errorMsg = $response['ResponseMsg'] ?? 'Failed to change password.';

                    // Check for specific error messages
                    if (stripos($errorMsg, 'incorrect') !== false || stripos($errorMsg, 'wrong') !== false) {
                        return back()
                            ->withInput()
                            ->withErrors(['current_password' => $errorMsg]);
                    }

                    return back()
                        ->withInput()
                        ->with('error', $errorMsg);
                }

                // Other error codes
                return back()
                    ->withInput()
                    ->with('error', $response['ResponseMsg'] ?? 'Failed to change password.');
            }

            return back()
                ->withInput()
                ->with('error', 'Unexpected response from server.');
        } catch (\Exception $e) {
            Log::error('UserAccountController@updatePassword Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred while changing password. Please try again.');
        }
    }

    /**
     * Show notifications page
     */
    public function notifications(Request $request)
    {
        $user = member();
        $token = session('node_token');
        $endpoint = 'user/home/notificationList'; // Add this to your config

        try {
            $payload = [
                'page' => $request->input('page', 1),
                'limit' => $request->input('limit', 10),
            ];

            $response = $this->nodeApi->post($endpoint, $payload, $token);

            $notifications = $response['data']['notifications'] ?? [];
            $totalRecords = $response['data']['totalRecords'] ?? 0;
            $unreadCount = $response['data']['unreadCount'] ?? 0;

            return view('pages.user.notifications', [
                'notifications' => $notifications,
                'totalRecords' => $totalRecords,
                'unreadCount' => $unreadCount,
            ]);
        } catch (\Exception $e) {
            Log::error('UserAccountController@notifications Error: ' . $e->getMessage());

            return view('pages.user.notifications', [
                'notifications' => [],
                'totalRecords' => 0,
                'unreadCount' => 0,
            ])->with(['error' => 'Unable to load notifications at the moment.']);
        }
    }

    /**
     * Get sub-occupations by main occupation ID
     */
    public function getSubOccupations($mainOccupationId)
    {
        $token = session('node_token');

        try {
            $endpoint = config('services.node_api.api_urls.occupationList');
            $payload = [
                'main_occupation_id' => $mainOccupationId,
                'page' => '1',
                'limit' => '200',
            ];

            $response = $this->nodeApi->post($endpoint, $payload, $token);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 200) {
                $subOccupations = $response['data']['occupationList'] ?? [];
                return response()->json([
                    'success' => true,
                    'data' => $subOccupations
                ]);
            }

            return response()->json([
                'success' => false,
                'data' => []
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching sub-occupations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'data' => []
            ]);
        }
    }
    /**
     * Show calendar page
     */
    public function calendar()
    {
        return view('pages.user.calendar');
    }
}
