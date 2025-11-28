<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class ContactInfoService
{
    protected $nodeApi;

    public function __construct(NodeApiService $nodeApi)
    {
        $this->nodeApi = $nodeApi;
    }

    public function getContactInfo()
    {
        try {
            $token = session('node_token'); // Remove if endpoint is public
            $endpoint = config('services.node_api.api_urls.getContactUs');
            $payload = [
            ];
            $response = $this->nodeApi->postJson($endpoint, $payload, $token);
            Log::info('Data of GetContactInfo :::', ['response' => $response]);
            if (isset($response['ResponseCode']) && $response['ResponseCode'] == 1) {
                return $response['data'] ?? [];
            }

            Log::warning('ContactInfoService@getContactInfo failed', ['response' => $response]);
            return [
                'address' => '123 Sheikh Zayed Road, Business Bay, Dubai',
                'phone' => '+971-2508750',
                'email' => 'info@ladolcevitaentertainment.com',
            ];
        } catch (\Exception $e) {
            Log::error('ContactInfoService@getContactInfo Error', ['error' => $e->getMessage()]);
            return [
                'address' => '123 Sheikh Zayed Road, Business Bay, Dubai',
                'phone' => '+971-2508750',
                'email' => 'info@ladolcevitaentertainment.com',
            ];
        }
    }
}
