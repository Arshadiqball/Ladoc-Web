<?php

namespace App\Http\Controllers;

use App\Services\NodeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class NewsletterController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    public function subscribe(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            $token = Session::get('node_token'); // Assuming authentication token is stored
            $payload = [
                'email' => $request->email,
                'subscribed_at' => now()->toDateTimeString(),
            ];

            $endpoint = config('services.node_api.api_urls.newsletterSubscribe');
            $response = $this->nodeApi->postJson($endpoint, $payload, $token);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return redirect()->back()->with('success', 'Subscription successful! Thank you.');
            }

            return redirect()->back()->with('error', $response['ResponseMsg'] ?? 'Subscription failed. Please try again.');
        } catch (\Exception $e) {
            Log::error('NewsletterController@subscribe Error', ['error' => $e->getMessage(), 'line' => $e->getLine()]);
            return redirect()->back()->with('error', 'An error occurred. Please try again later.');
        }
    }
}
