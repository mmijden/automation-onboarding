<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GreenlakeService
{
    protected string $baseUrl = 'https://global.api.greenlake.hpe.com';
    protected string $token;

    public function __construct()
    {
        $this->token = config('services.greenlake.token'); 
    }

    public function getAllMspTenants(): array
    {
        $response = Http::withToken($this->token)
            ->get("{$this->baseUrl}/workspaces/v1/msp-tenants");

        return [
            'status_code' => $response->status(),
            'response' => $response->json(),
        ];
    }
}
