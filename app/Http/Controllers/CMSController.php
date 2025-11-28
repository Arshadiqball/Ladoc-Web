<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class CMSController extends Controller
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    /**
     * Display CMS page by slug
     */
    public function show($slug)
    {
        try {
            $endpoint = config('services.node_api.api_urls.cmsPageBySlug');
            $payload = [
                'slug' => $slug
            ];

            Log::info('Fetching CMS page', [
                'slug' => $slug,
                'endpoint' => $endpoint,
                'payload' => $payload
            ]);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('CMS page response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'has_page' => isset($response['data']['page'])
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1 && isset($response['data'])) {
                // Page data is directly in 'data', not 'data.page'
                $page = $response['data'];
                return $this->renderPage($page);
            }

            // If page not found, return 404
            abort(404, $response['ResponseMsg'] ?? 'Page not found');
        } catch (\Exception $e) {
            Log::error('CMSController@show Error', [
                'slug' => $slug,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            abort(404, 'Page not found');
        }
    }

    /**
     * Render page based on type
     */
    private function renderPage($page)
    {
        $pageType = $page['page_type'] ?? 'content';
        $slug = $page['slug'] ?? '';

        // Map page types to views
        $viewMap = [
            'about' => 'pages.cms.about',
            'contact' => 'pages.cms.contact',
            'content' => 'pages.cms.content',
        ];

        $view = $viewMap[$pageType] ?? 'pages.cms.content';

        // Special handling for specific pages
        if ($slug === 'faqs') {
            $view = 'pages.cms.faqs';
        } elseif ($slug === 'privacy-policy' || $slug === 'terms-conditions') {
            $view = 'pages.cms.legal';
        }

        return view($view, compact('page'));
    }

    /**
     * Submit contact form
     */
    public function submitContactForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ], [
            'full_name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please select a subject.',
            'message.required' => 'Please enter your message.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $endpoint = config('services.node_api.api_urls.contactForm');

            // Fetch the contact-us page to get the form section_id
            $pageResponse = $this->nodeApi->post(
                config('services.node_api.api_urls.cmsPageBySlug'),
                ['slug' => 'contact-us']
            );

            if (!isset($pageResponse['ResponseCode']) || $pageResponse['ResponseCode'] != 1 || !isset($pageResponse['data'])) {
                throw new \Exception('Failed to fetch contact page details');
            }

            $page = $pageResponse['data'];
            $formSection = collect($page['sections'])->firstWhere('section_type', 'form');

            if (!$formSection) {
                throw new \Exception('Form section not found');
            }

            $payload = [
                'page_slug' => 'contact-us',
                'section_id' => $formSection['section_id'],
                'form_data' => [
                    'full_name' => $request->full_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'subject' => $request->subject,
                    'message' => $request->message,
                ],
            ];

            Log::info('Submitting contact form', [
                'email' => $request->email,
                'subject' => $request->subject,
                'payload' => $payload
            ]);

            $response = $this->nodeApi->post($endpoint, $payload);

            Log::info('Contact form response', [
                'response_code' => $response['ResponseCode'] ?? null,
                'response_msg' => $response['ResponseMsg'] ?? null
            ]);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return back()->with('success', $response['ResponseMsg'] ?? 'Thank you! Your message has been sent successfully.');
            }

            return back()
                ->withInput()
                ->with('error', $response['ResponseMsg'] ?? 'Failed to send message. Please try again.');
        } catch (\Exception $e) {
            Log::error('CMSController@submitContactForm Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with('error', 'An error occurred. Please try again later.');
        }
    }
}
