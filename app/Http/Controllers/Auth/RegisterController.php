<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\NodeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    /**
     * Step 1: Show authentication form (email, phone, name)
     */
    public function showAuthenticationForm()
    {
        // Clear any previous registration data
        Session::forget('registration_data');

        return view('auth.register.step1-authentication');
    }

    /**
     * Step 1: Send OTP to email/phone
     */
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'ccode' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'ccode.required' => 'Country code is required.',
            'phone.required' => 'Phone number is required.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $endpoint = config('services.node_api.api_urls.sendOTP');

            $payload = [
                'email' => $request->email,
                'ccode' => $request->ccode,
                'phone' => $request->phone,
                'username' => $request->first_name . ' ' . $request->last_name,
                'user_type' => 'member',
            ];

            Log::info('Sending OTP for registration', [
                'email' => $request->email,
                'phone' => $request->phone
            ]);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Send OTP response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                // Store registration data in session
                Session::put('registration_data', [
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'ccode' => $request->ccode,
                    'phone' => $request->phone,
                ]);

                return redirect()->route('member.register.verify-otp')
                    ->with('success', $response['ResponseMsg'] ?? 'OTP sent successfully to your email.');
            }

            return back()
                ->withInput()
                ->with('error', $response['ResponseMsg'] ?? 'Failed to send OTP. Please try again.');

        } catch (\Exception $e) {
            Log::error('RegisterController@sendOtp Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Step 2: Show OTP verification form
     */
    public function showOtpForm()
    {
        if (!Session::has('registration_data')) {
            return redirect()->route('member.register.authentication')
                ->with('error', 'Please start registration from the beginning.');
        }

        return view('auth.register.step2-verify-otp');
    }

    /**
     * Step 2: Verify OTP (not needed - go directly to step 3)
     */
    public function verifyOtp(Request $request)
    {
        if (!Session::has('registration_data')) {
            return redirect()->route('member.register.authentication')
                ->with('error', 'Please start registration from the beginning.');
        }

        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:4',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Store OTP in session and move to next step
        $registrationData = Session::get('registration_data');
        $registrationData['otp'] = $request->otp;
        Session::put('registration_data', $registrationData);

        return redirect()->route('member.register.details')
            ->with('success', 'OTP verified successfully.');
    }

    /**
     * Step 2: Resend OTP
     */
    public function resendOtp()
    {
        if (!Session::has('registration_data')) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please start again.'
            ], 400);
        }

        try {
            $registrationData = Session::get('registration_data');
            $endpoint = config('services.node_api.api_urls.sendOtp');

            $payload = [
                'email' => $registrationData['email'],
                'ccode' => $registrationData['ccode'],
                'phone' => $registrationData['phone'],
                'user_name' => $registrationData['first_name'] . ' ' . $registrationData['last_name'],
                'user_type' => 'member',
            ];

            $response = $this->nodeApi->post($endpoint, $payload);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return response()->json([
                    'success' => true,
                    'message' => $response['ResponseMsg'] ?? 'OTP resent successfully.'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $response['ResponseMsg'] ?? 'Failed to resend OTP.'
            ], 400);

        } catch (\Exception $e) {
            Log::error('RegisterController@resendOtp Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while resending OTP.'
            ], 500);
        }
    }

    /**
     * Step 3: Show registration details form
     */
    public function showDetailsForm()
    {
        if (!Session::has('registration_data')) {
            return redirect()->route('member.register.authentication')
                ->with('error', 'Please start registration from the beginning.');
        }

        try {
            // Fetch occupations, countries, nationalities
            $token = null; // No token needed for public endpoints
            $occupations = $this->getOccupationList($token);
            $countries = $this->getCountriesList();
            $nationalities = $this->getNationalitiesList();

            $registrationData = Session::get('registration_data');

            return view('auth.register.step3-details', [
                'registrationData' => $registrationData,
                'occupations' => $occupations,
                'countries' => $countries,
                'nationalities' => $nationalities,
            ]);
        } catch (\Exception $e) {
            Log::error('RegisterController@showDetailsForm Error: ' . $e->getMessage());

            return redirect()->route('member.register.authentication')
                ->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Step 3: Complete registration
     */
    public function completeRegistration(Request $request)
    {
        if (!Session::has('registration_data')) {
            return back()->with('error', 'Session expired. Please start again.');
        }

        $validator = Validator::make($request->all(), [
            'profile' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'dob' => 'required|date|before:today',
            'main_occupation' => 'required|string',
            'occupation' => 'required|string',
            'country' => 'required|string',
            'nationality' => 'required|string',
            'instagram_handler' => 'required|string|max:100',
            'followers' => 'required|integer|min:0',
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|same:password',
            'privacy_policy' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $registrationData = Session::get('registration_data');
            $endpoint = config('services.node_api.api_urls.register');

            // Use Guzzle for multipart upload
            $client = new \GuzzleHttp\Client([
                'base_uri' => config('services.node_api.base_url'),
                'timeout' => 120,
                'connect_timeout' => 60,
            ]);

            $multipart = [
                ['name' => 'profile', 'contents' => fopen($request->file('profile')->getRealPath(), 'r'), 'filename' => $request->file('profile')->getClientOriginalName()],
                ['name' => 'email', 'contents' => $registrationData['email']],
                ['name' => 'ccode', 'contents' => $registrationData['ccode']],
                ['name' => 'phone', 'contents' => $registrationData['phone']],
                ['name' => 'user_name', 'contents' => $registrationData['first_name']],
                ['name' => 'last_name', 'contents' => $registrationData['last_name']],
                ['name' => 'country', 'contents' => $request->country],
                ['name' => 'nationality', 'contents' => $request->nationality],
                ['name' => 'user_type', 'contents' => 'member'],
                ['name' => 'followers', 'contents' => $request->followers],
                ['name' => 'instagram_handler', 'contents' => ltrim($request->instagram_handler, '@')],
                ['name' => 'password', 'contents' => md5($request->password)],
                ['name' => 'dob', 'contents' => $request->dob],
                ['name' => 'main_occupation', 'contents' => $request->main_occupation],
                ['name' => 'occupation', 'contents' => $request->occupation],
            ];

            Log::info('Completing member registration', [
                'email' => $registrationData['email']
            ]);

            $response = $client->post($endpoint, [
                'headers' => [
                    'Accept' => 'application/json',
                    'versioncode' => '26',
                    'devicetype' => 'android',
                ],
                'multipart' => $multipart,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            Log::info('Registration response', [
                'response_code' => $result['ResponseCode'] ?? null
            ]);

            if (isset($result['ResponseCode']) && $result['ResponseCode'] == 1) {
                // Clear session data
                Session::forget('registration_data');

                return redirect()->route('member.register.success')
                    ->with('success', $result['ResponseMsg'] ?? 'Registration successful!');
            }

            return back()
                ->withInput()
                ->with('error', $result['ResponseMsg'] ?? 'Registration failed. Please try again.');

        } catch (\Exception $e) {
            Log::error('RegisterController@completeRegistration Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred during registration. Please try again.');
        }
    }

    /**
     * Step 4: Show success page
     */
    public function showSuccessPage()
    {
        return view('auth.register.step4-success');
    }

    /**
     * Get sub-occupations by main occupation ID
     */
    public function getSubOccupations($mainOccupationId)
    {
        try {
            $token = null;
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

    // Helper methods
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

            if (isset($response['ResponseCode']) && ($response['ResponseCode'] == 200 || $response['ResponseCode'] == 1)) {
                return $response['data']['occupationList'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching occupations: ' . $e->getMessage());
            return [];
        }
    }

    private function getCountriesList()
    {
        return [
            ['code' => 'ae', 'name' => 'United Arab Emirates'],
            ['code' => 'us', 'name' => 'United States'],
            ['code' => 'gb', 'name' => 'United Kingdom'],
            ['code' => 'sa', 'name' => 'Saudi Arabia'],
            ['code' => 'in', 'name' => 'India'],
            ['code' => 'pk', 'name' => 'Pakistan'],
            // Add more countries
        ];
    }

    private function getNationalitiesList()
    {
        return [
            'Afghan', 'Albanian', 'Algerian', 'American', 'Argentinian', 'Australian',
            'Austrian', 'Bangladeshi', 'Belgian', 'Brazilian', 'British', 'Canadian',
            'Chinese', 'Colombian', 'Cuban', 'Czech', 'Danish', 'Dutch', 'Egyptian',
            'Emirati', 'Filipino', 'Finnish', 'French', 'German', 'Greek', 'Indian',
            // Add more nationalities
        ];
    }
}
