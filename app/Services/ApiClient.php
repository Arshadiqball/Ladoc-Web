<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiClient
{
    protected $baseUrl;
    protected $defaultHeaders;

    public function __construct()
    {
        $this->baseUrl = config('services.node_api.base_url');
        $this->defaultHeaders = config('services.node_api.headers');
    }

    public function post($endpoint, $data = [], $token = null)
    {
        $request = Http::asForm()->withHeaders($this->defaultHeaders);

        if ($token) {
            $request->withToken($token);
        }

        $response = $request->post($this->baseUrl . ltrim($endpoint, '/'), $data);

        return $response->json();
    }

    public function get($endpoint, $token = null)
    {
        $request = Http::withHeaders(array_merge(
            $this->defaultHeaders,
            ['Accept' => 'application/json']
        ));

        if ($token) {
            $request->withToken($token);
        }

        $response = $request->get($this->baseUrl . ltrim($endpoint, '/'));

        return $response->json();
    }
}
