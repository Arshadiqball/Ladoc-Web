<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\NodeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class InviteController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    public function index(Request $request)
    {
        try {
            $tab = $request->get('tab', 'invites');
            $page = (int)$request->get('page', 1);
            $limit = 20;

            $token = Session::get('node_token');
            $user = Session::get('node_user');
            $userId = $user['_id'];
            // dd($userId);

            if (!$token || !$userId) {
                return redirect()->route('member.login')->with('error', 'Please login to continue.');
            }
            $invites = $this->getInvitesList($page, $limit, $token, $userId) ?? [];
            $eventRequests = $this->getEventRequests($page, $limit, $token, $userId) ?? [];

            // dd($invites,$eventRequests);
            // if ($tab == 'invites') {
            //     $eventRequests = [];
            // } else {
            //     $invites = [];
            // }
            // dd($tab,$invites);
            return view('member.invites.index', compact('invites', 'eventRequests', 'tab', 'page'));
        } catch (\Exception $e) {
            Log::error('InviteController@index Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return view('member.invites.index', [
                'invites' => ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => $limit],
                'eventRequests' => ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => $limit],
                'tab' => $tab ?? 'invites',
                'page' => 1
            ])->with('error', 'Unable to load invites.');
        }
    }

    public function show($eventId, Request $request)
    {
        try {
            $token = Session::get('node_token');
            $invitationId = $request->get('invitation_id');

            if (!$token) {
                return redirect()->route('login')->with('error', 'Please login to continue.');
            }

            $endpoint = config('services.node_api.api_urls.inviteDetails');
            $payload = ['event_id' => $eventId];

            Log::info('Fetching invite details', $payload);
            $response = $this->nodeApi->postJson($endpoint, $payload, $token);

            Log::info('Invite details response', ['response_code' => $response['ResponseCode'] ?? null]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                $invite = $response['data'] ?? null;
                if (!$invite) {
                    abort(404, 'Invite not found');
                }
                // dd($invite);
                return view('member.invites.show', compact('invite', 'eventId', 'invitationId'));
            }

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 4) {
                abort(404, $response['ResponseMsg'] ?? 'Invite not found');
            }

            abort(404, 'Invite not found');
        } catch (\Exception $e) {
            Log::error('InviteController@show Error', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            abort(404, 'Invite not found');
        }
    }

    public function cancel(Request $request)
    {
        try {
            $token = Session::get('node_token');
            $userId = Session::get('node_user_id');

            if (!$token || !$userId) {
                return response()->json(['success' => false, 'message' => 'Authentication required'], 401);
            }

            $endpoint = config('services.node_api.api_urls.cancelInvitation');
            $payload = [
                'user_id' => $userId,
                'event_id' => $request->event_id,
                'invitation_id' => $request->invitation_id,
            ];

            Log::info('Canceling invitation', $payload);
            $response = $this->nodeApi->postJson($endpoint, $payload, $token);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return response()->json([
                    'success' => true,
                    'message' => $response['ResponseMsg'] ?? 'Invitation canceled successfully'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $response['ResponseMsg'] ?? 'Failed to cancel invitation'
            ], 400);
        } catch (\Exception $e) {
            Log::error('InviteController@cancel Error', ['error' => $e->getMessage(), 'line' => $e->getLine()]);
            return response()->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }

    public function markAsOpened(Request $request)
    {
        try {
            $token = Session::get('node_token');

            if (!$token) {
                return response()->json(['success' => false], 401);
            }

            // Note: The API endpoint for marking as opened is not provided. Assuming it exists.
            $endpoint = config('services.node_api.api_urls.openNotification');
            $payload = ['notification_id' => $request->notification_id];

            $response = $this->nodeApi->postJson($endpoint, $payload, $token);
            return response()->json(['success' => isset($response['ResponseCode']) && $response['ResponseCode'] == 1]);
        } catch (\Exception $e) {
            Log::error('InviteController@markAsOpened Error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false], 500);
        }
    }

    private function getInvitesList($page, $limit, $token, $userId)
    {
        try {
            $endpoint = config('services.node_api.api_urls.invitesList');
            $payload = ['page' => $page, 'limit' => $limit];

            $response = $this->nodeApi->postJson($endpoint, $payload, $token);
            // dd($response);
            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                $invitesList = $response['data']['invitesList'] ?? [];
                $totalRecords = $response['totalRecords'] ?? 0;
                return [
                    'data' => $invitesList,
                    'total' => $totalRecords,
                    'current_page' => $page,
                    'per_page' => $limit,
                    'last_page' => ceil($totalRecords / $limit),
                ];
            }
            return ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => $limit, 'last_page' => 1];
        } catch (\Exception $e) {
            Log::error('Error fetching invites list', ['error' => $e->getMessage()]);
            return ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => $limit, 'last_page' => 1];
        }
    }

    private function getEventRequests($page, $limit, $token, $userId)
    {
        try {
            // Note: The `pendingInvitationList` endpoint is not provided. Assuming it exists and follows a similar structure.
            $endpoint = config('services.node_api.api_urls.pendingInvitationList');
            $payload = ['page' => $page, 'limit' => $limit];

            $response = $this->nodeApi->postJson($endpoint, $payload, $token);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                $events = $response['data']['events'] ?? [];
                $totalRecords = $response['totalRecords'] ?? 0;
                return [
                    'data' => $events,
                    'total' => $totalRecords,
                    'current_page' => $page,
                    'per_page' => $limit,
                    'last_page' => ceil($totalRecords / $limit),
                ];
            }
            return ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => $limit, 'last_page' => 1];
        } catch (\Exception $e) {
            Log::error('Error fetching event requests', ['error' => $e->getMessage()]);
            return ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => $limit, 'last_page' => 1];
        }
    }
}
