<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;

class NodeApiService
{
    protected $client;
    protected $baseUrl;
    protected $headers;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.node_api.base_url'), '/');

        $this->client = new Client([
            'base_uri' => config('services.node_api.base_url'),
            'timeout'  => 30,
            'connect_timeout' => 120,
        ]);

        $this->headers = config('services.node_api.headers');
    }

    public function post($endpoint, array $data = [], $token = null)
    {
        try {
            $token = $token ?? session('node_token');
            $options = [
                'headers' => $this->prepareHeaders($token),
                'form_params' => $data,
            ];

            $response = $this->client->post($endpoint, $options);
            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            Log::error('NodeApiService POST Error: ' . $e->getMessage());
            return ['ResponseCode' => 0, 'ResponseMsg' => 'API request failed'];
        }
    }

    public function postJson($endpoint, $data = [], $token = null)
    {
        try {
            $headers = [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'versioncode' => '25',
                'devicetype' => 'android',
            ];

            if ($token) {
                $headers['Authorization'] = 'Bearer ' . $token;
            }

            // Build full URL
            $url = config('services.node_api.base_url') .  ltrim($endpoint, '/');

            Log::info('NodeAPI Request (JSON)', [
                'url' => $url,
                'data' => $data
            ]);

            $response = $this->client->post($url, [
                'headers' => $headers,
                'json' => $data,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            Log::info('NodeAPI Response', [
                'status' => $response->getStatusCode(),
                'data' => $result
            ]);

            return $result;
        } catch (GuzzleException $e) {
            Log::error('NodeAPI Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);

            if (method_exists($e, 'hasResponse') && $e->hasResponse()) {
                $response = $e->getResponse();
                $body = $response->getBody()->getContents();
                Log::error('NodeAPI Error Response', [
                    'status_code' => $response->getStatusCode(),
                    'body' => $body
                ]);

                $errorData = json_decode($body, true);
                if ($errorData) {
                    return $errorData;
                }
            }

            return [
                'ResponseCode' => 0,
                'ResponseMsg' => 'Connection error. Please try again.',
                'Result' => false
            ];
        }
    }

    /**
     * POST request with form-data (for endpoints that require form-data)
     */
    public function postFormData($endpoint, $data = [], $token = null)
    {
        try {
            $headers = [
                'Accept' => 'application/json',
                'versioncode' => '26',
                'devicetype' => 'web',
            ];

            if ($token) {
                $headers['Authorization'] = 'Bearer ' . $token;
            }

            // Build full URL
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

            Log::info('NodeAPI Request (Form-Data)', [
                'url' => $url,
                'data' => $data
            ]);

            $response = $this->client->post($url, [
                'headers' => $headers,
                'form_params' => $data, // Use form_params for form-data
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            Log::info('NodeAPI Response', [
                'status' => $response->getStatusCode(),
                'data' => $result
            ]);

            return $result;
        } catch (GuzzleException $e) {
            Log::error('NodeAPI Form-Data Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);

            if (method_exists($e, 'hasResponse') && $e->hasResponse()) {
                $response = $e->getResponse();
                $body = $response->getBody()->getContents();
                Log::error('NodeAPI Error Response', [
                    'status_code' => $response->getStatusCode(),
                    'body' => $body
                ]);

                $errorData = json_decode($body, true);
                if ($errorData) {
                    return $errorData;
                }
            }

            return [
                'ResponseCode' => 0,
                'ResponseMsg' => 'Connection error. Please try again.',
                'Result' => false
            ];
        }
    }

    // public function get($endpoint, $token = null)
    // {
    //     $token = $token ?? session('node_token');
    //     try {
    //         $options = ['headers' => $this->prepareHeaders($token)];
    //         $response = $this->client->get($endpoint, $options);
    //         return json_decode($response->getBody()->getContents(), true);
    //     } catch (RequestException $e) {
    //         Log::error('NodeApiService GET Error: ' . $e->getMessage());
    //         return ['ResponseCode' => 0, 'ResponseMsg' => 'API request failed'];
    //     }
    // }

    /**
     * GET request
     */
   /**
     * GET request
     */
    /**
     * GET request
     */
    public function get($endpoint, $token = null)
    {
        try {
            $headers = $this->prepareHeaders($token);
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

            Log::info('NodeAPI GET Request', ['url' => $url]);

            $response = $this->client->get($url, [
                'headers' => $headers,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            Log::info('NodeAPI GET Response', [
                'status' => $response->getStatusCode(),
                'has_data' => isset($result['data'])
            ]);

            return $result;

        } catch (GuzzleException $e) {
            return $this->handleException($e, 'GET', $endpoint);
        }
    }

    /**
     * Handle exceptions consistently
     */
    protected function handleException(GuzzleException $e, $method, $endpoint)
    {
        Log::error("NodeAPI {$method} Error", [
            'endpoint' => $endpoint,
            'error' => $e->getMessage(),
            'code' => $e->getCode(),
        ]);

        // Try to get response body if available
        if (method_exists($e, 'hasResponse') && $e->hasResponse()) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();

            Log::error('NodeAPI Error Response', [
                'status_code' => $statusCode,
                'body' => $body
            ]);

            // Try to parse error response
            $errorData = json_decode($body, true);
            if ($errorData) {
                return $errorData;
            }

            // Return formatted error for specific status codes
            if ($statusCode == 401) {
                return [
                    'ResponseCode' => 0,
                    'ResponseMsg' => 'Unauthorized. Please login again.',
                    'Result' => false
                ];
            }

            if ($statusCode == 404) {
                return [
                    'ResponseCode' => 0,
                    'ResponseMsg' => 'Resource not found.',
                    'Result' => false
                ];
            }

            if ($statusCode == 500) {
                return [
                    'ResponseCode' => 0,
                    'ResponseMsg' => 'Server error. Please try again later.',
                    'Result' => false
                ];
            }
        }

        // Generic error response
        return [
            'ResponseCode' => 0,
            'ResponseMsg' => 'Connection error. Please try again.',
            'Result' => false
        ];
    }

    protected function prepareHeaders($token = null)
    {
        $headers = array_merge($this->headers, [
            'Accept' => 'application/json',
            'versioncode' => '3'
        ]);

        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        return $headers;
    }
}
