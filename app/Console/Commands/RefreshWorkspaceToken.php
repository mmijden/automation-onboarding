<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class RefreshWorkspaceToken extends Command
{
    protected $signature = 'greenlake:refresh-workspace-token';
    protected $description = 'Vernieuw de tenant specifieke API-client token (workspace) en bewaar in cache.';

    private const LAST_WORKSPACE_CREDENTIALS_KEY = 'last_workspace_credentials';
    private const WORKSPACE_ACCESS_TOKEN_CACHE_KEY = 'greenlake_workspace_access_token';
    private const WORKSPACE_TOKEN_META_CACHE_KEY = 'greenlake_workspace_token_meta';

    public function handle(): int
    {
        $credentials = Cache::get(self::LAST_WORKSPACE_CREDENTIALS_KEY, []);
        $clientId = $credentials['clientId'] ?? $credentials['client_id'] ?? null;
        $clientSecret = $credentials['clientSecret'] ?? $credentials['client_secret'] ?? null;

        if (! $clientId || ! $clientSecret) {
            $this->error('Geen workspace clientId/clientSecret in cache. Maak eerst credentials aan.');
            return self::FAILURE;
        }

        $tokenUrl = env('GREENLAKE_TOKEN_URL', 'https://sso.common.cloud.hpe.com/as/token.oauth2');

        try {
            $response = Http::timeout(30)
                ->asForm()
                ->post($tokenUrl, [
                    'grant_type' => 'client_credentials',
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                ]);
        } catch (Throwable $exception) {
            $this->error('Workspace token refresh call faalde: ' . $exception->getMessage());
            return self::FAILURE;
        }

        if (! $response->successful()) {
            $this->error('Workspace token refresh antwoord: HTTP ' . $response->status() . ' - ' . $response->body());
            return self::FAILURE;
        }

        $payload = $response->json();
        $accessToken = $payload['access_token'] ?? null;
        $expiresIn = (int) ($payload['expires_in'] ?? 3600);

        if (! $accessToken) {
            $this->error('Geen access_token in response.');
            return self::FAILURE;
        }

        $ttl = $expiresIn > 120 ? $expiresIn - 60 : $expiresIn;
        Cache::put(self::WORKSPACE_ACCESS_TOKEN_CACHE_KEY, $accessToken, $ttl);
        Cache::put(self::WORKSPACE_TOKEN_META_CACHE_KEY, [
            'cached_at' => now()->toISOString(),
            'expires_in' => $expiresIn,
            'workspaceId' => $credentials['workspaceId'] ?? null,
            'client_id' => $clientId,
        ], $ttl);

        $this->info('Workspace access token vernieuwd en in cache opgeslagen.');

        return self::SUCCESS;
    }
}
