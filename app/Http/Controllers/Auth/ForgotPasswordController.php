<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\NodeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    /**
     * Show forgot password form (Step 1)
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send OTP to email (Step 2)
     */
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $endpoint = config('services.node_api.api_urls.forgotPassword');

            $payload = [
                'email' => $request->email,
                'user_type' => strtolower(isset($request->user_type) ? $request->user_type : 'member'),
            ];

            Log::info('Sending forgot password OTP', $payload);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Forgot password OTP response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                // Store email in session for next steps
                Session::put('reset_email', $request->email);

                return redirect()->route('password.verify-otp')
                    ->with('success', $response['ResponseMsg'] ?? 'OTP sent successfully to your email.');
            }

            return back()
                ->withInput()
                ->with('error', $response['ResponseMsg'] ?? 'Failed to send OTP. Please try again.');

        } catch (\Exception $e) {
            Log::error('ForgotPasswordController@sendOtp Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Show OTP verification form (Step 3)
     */
    public function showVerifyOtpForm()
    {
        if (!Session::has('reset_email')) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        return view('auth.verify-otp');
    }

    /**
     * Verify OTP (Step 4)
     */
    public function verifyOtp(Request $request)
    {
        if (!Session::has('reset_email')) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:4',
        ], [
            'otp.required' => 'OTP is required.',
            'otp.size' => 'OTP must be 4 digits.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $endpoint = config('services.node_api.api_urls.verifyOTP');
            $email = Session::get('reset_email');

            $payload = [
                'email' => $email,
                'otp' => $request->otp,
                'user_type' => strtolower(isset($request->user_type) ? $request->user_type : 'member'),
            ];

            Log::info('Verifying OTP', [
                'email' => $email
            ]);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Verify OTP response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                // Store OTP verification status
                Session::put('otp_verified', true);

                return redirect()->route('password.reset')
                    ->with('success', 'OTP verified successfully. Please set your new password.');
            }

            return back()
                ->withInput()
                ->with('error', $response['ResponseMsg'] ?? 'Invalid OTP. Please try again.');

        } catch (\Exception $e) {
            Log::error('ForgotPasswordController@verifyOtp Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Resend OTP
     */
    public function resendOtp()
    {
        if (!Session::has('reset_email')) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        try {
            $endpoint = config('services.node_api.api_urls.forgotPassword');
            $email = Session::get('reset_email');

            $payload = [
                'email' => $email,
                'user_type' => strtolower('member'),
            ];

            Log::info('Resending OTP', [
                'email' => $email
            ]);

            $response = $this->nodeApi->post($endpoint, $payload);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return back()->with('success', 'OTP resent successfully to your email.');
            }

            return back()->with('error', $response['ResponseMsg'] ?? 'Failed to resend OTP.');

        } catch (\Exception $e) {
            Log::error('ForgotPasswordController@resendOtp Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Show reset password form (Step 5)
     */
    public function showResetForm()
    {
        if (!Session::has('reset_email') || !Session::has('otp_verified')) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        return view('auth.reset-password');
    }

    /**
     * Reset password (Step 6)
     */
    public function resetPassword(Request $request)
    {
        if (!Session::has('reset_email') || !Session::has('otp_verified')) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password',
        ], [
            'password.required' => 'New password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.same' => 'Passwords do not match.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $endpoint = config('services.node_api.api_urls.resetPassword');
            $email = Session::get('reset_email');

            $payload = [
                'email' => $email,
                'user_type' => strtolower(isset($request->user_type) ? $request->user_type : 'member'),
                'new_password' => md5($request->password),
            ];

            Log::info('Resetting password', [
                'email' => $email
            ]);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Reset password response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                // Clear session data
                Session::forget(['reset_email', 'otp_verified']);

                return redirect()->route('password.success')
                    ->with('success', $response['ResponseMsg'] ?? 'Password reset successfully!');
            }

            return back()
                ->withInput()
                ->with('error', $response['ResponseMsg'] ?? 'Failed to reset password. Please try again.');

        } catch (\Exception $e) {
            Log::error('ForgotPasswordController@resetPassword Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Show success page (Step 7)
     */
    public function showSuccessPage()
    {
        return view('auth.password-reset-success');
    }
}
