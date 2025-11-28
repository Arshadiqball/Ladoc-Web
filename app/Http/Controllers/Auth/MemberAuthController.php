<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Services\ApiClient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MemberAuthController extends Controller
{
    protected $nodeApi;

    public function __construct(ApiClient $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }
    public function showLoginForm()
    {
        if (Session::has('node_user')) {
            return redirect()->route('user.account');
        }
        return view('auth.login');
    }
    // public function showLoginForm()
    // {
    //     if (Auth::check()) {
    //         return redirect()->route('user.account');
    //     }

    //     return view('auth.login');
    // }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $payload = [
            'email' => $request->email,
            'password' => md5($request->password),
            'user_type' => 'member', // fixed as per your Node API
        ];

        $response = $this->nodeApi->post('/user/login', $payload);

        if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
            $user = $response['data'];
            // dd($user);
            Session::put('node_token', $user['token']);
            Session::put('node_user', $user);

            return redirect()->route('user.account')->with('success', 'Welcome, ' . $user['user_name'] . '!');
        }

        $message = $response['ResponseMsg'] ?? 'Invalid credentials.';
        return back()->withErrors(['email' => $message]);
    }

    public function logout()
    {
        Session::forget(['node_token', 'node_user']);
        return redirect()->route('home')->with('success', 'You have been logged out.');
    }

    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('user.account');
        }

        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'member_type' => 'required|in:guest,singer,dancer,influencer',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'member_type' => $request->member_type,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(), // Auto-verify for now
        ]);

        // Log the user in
        Auth::login($user);

        return redirect()
            ->route('user.account')
            ->with('success', 'Welcome to La Dolce Vita, ' . $user->name . '!');
    }

}
