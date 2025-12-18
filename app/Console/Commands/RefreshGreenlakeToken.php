<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class RefreshGreenlakeToken extends Command
{
    protected $signature = 'greenlake:refresh-token';
    protected $description = 'Vernieuw het GreenLake manager access token en bewaar het in cache.';

    private const ACCESS_TOKEN_CACHE_KEY = 'greenlake_manager_access_token';
    private const REFRESH_TOKEN_CACHE_KEY = 'greenlake_manager_refresh_token';

    public function handle(): int
    {
        $clientId = env('GREENLAKE_CLIENT_ID');
        $clientSecret = env('GREENLAKE_CLIENT_SECRET');

        if (! $clientId || ! $clientSecret) {
            $this->error('Ontbrekende GREENLAKE_CLIENT_ID of GREENLAKE_CLIENT_SECRET in .env.');
            return self::FAILURE;
        }

        $response = $this->requestNewToken($clientId, $clientSecret);

        if (! $response) {
            return self::FAILURE;
        }

        if (! $response->successful()) {
            $this->error('Token refresh antwoord: HTTP ' . $response->status() . ' - ' . $response->body());
            return self::FAILURE;
        }

        $payload = $response->json();
        $newAccess = $payload['access_token'] ?? null;
        $newRefresh = $payload['refresh_token'] ?? null;
        $expiresIn = (int) ($payload['expires_in'] ?? 3600);

        if (! $newAccess) {
            $this->error('Geen access_token in response.');
            return self::FAILURE;
        }

        $ttl = $expiresIn > 120 ? $expiresIn - 60 : $expiresIn;
        Cache::put(self::ACCESS_TOKEN_CACHE_KEY, $newAccess, $ttl);

        if ($newRefresh) {
            Cache::forever(self::REFRESH_TOKEN_CACHE_KEY, $newRefresh);
        }

        $this->writeTokenToEnv($newAccess);
        $this->synchronizeProcessEnvironment($newAccess);

        $this->info('GreenLake token vernieuwd en opgeslagen in cache en .env.');

        return self::SUCCESS;
    }

    private function requestNewToken(string $clientId, string $clientSecret): ?\Illuminate\Http\Client\Response
    {
        $refreshToken = Cache::get(self::REFRESH_TOKEN_CACHE_KEY, env('GREENLAKE_REFRESH_TOKEN'));
        $preferredGrant = env('GREENLAKE_TOKEN_GRANT_TYPE');

        if ($preferredGrant === 'refresh_token' || ($refreshToken && $preferredGrant !== 'client_credentials')) {
            return $this->requestTokenViaRefreshToken($clientId, $clientSecret, $refreshToken);
        }

        return $this->requestTokenViaClientCredentials($clientId, $clientSecret);
    }

    private function requestTokenViaRefreshToken(string $clientId, string $clientSecret, ?string $refreshToken): ?\Illuminate\Http\Client\Response
    {
        if (! $refreshToken) {
            $this->warn('Geen refresh_token beschikbaar. Verval naar client_credentials-flow.');
            return $this->requestTokenViaClientCredentials($clientId, $clientSecret);
        }

        $tokenUrl = env('GREENLAKE_TOKEN_URL', 'https://sso.common.cloud.hpe.com/as/token.oauth2');

        try {
            return Http::timeout(30)
                ->asForm()
                ->post($tokenUrl, [
                    'grant_type' => 'refresh_token',
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'refresh_token' => $refreshToken,
                ]);
        } catch (Throwable $exception) {
            $this->error('Token refresh call faalde: ' . $exception->getMessage());
            return null;
        }
    }

    private function requestTokenViaClientCredentials(string $clientId, string $clientSecret): ?\Illuminate\Http\Client\Response
    {
        $tokenUrl = env('GREENLAKE_CLIENT_CREDENTIALS_URL')
            ?: env('GREENLAKE_TOKEN_URL', 'https://sso.common.cloud.hpe.com/as/token.oauth2');

        try {
            return Http::timeout(30)
                ->asForm()
                ->post($tokenUrl, [
                    'grant_type' => 'client_credentials',
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                ]);
        } catch (Throwable $exception) {
            $this->error('Client credentials token call faalde: ' . $exception->getMessage());
            return null;
        }
    }

    private function writeTokenToEnv(string $token): void
    {
        $envPath = base_path('.env');

        if (! File::exists($envPath)) {
            $this->warn('.env bestand niet gevonden; sla overschrijven over.');
            return;
        }

        $content = File::get($envPath);

        foreach (['GREENLAKE_MANAGER_ACCESS_TOKEN', 'GREENLAKE_API_TOKEN'] as $key) {
            $content = $this->replaceEnvValue($content, $key, $token);
        }

        File::put($envPath, $content);
    }

    private function replaceEnvValue(string $content, string $key, string $value): string
    {
        $escapedValue = $this->escapeEnvValue($value);
        $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';

        if (preg_match($pattern, $content)) {
            return preg_replace($pattern, $key . '=' . $escapedValue, $content, 1);
        }

        $separator = str_ends_with($content, PHP_EOL) ? '' : PHP_EOL;

        return $content . $separator . $key . '=' . $escapedValue . PHP_EOL;
    }

    private function escapeEnvValue(string $value): string
    {
        if ($value === '') {
            return '""';
        }

        if (Str::contains($value, ["\n", "\r", ' ', '#', '"'])) {
            return '"' . addcslashes($value, '"') . '"';
        }

        return $value;
    }

    private function synchronizeProcessEnvironment(string $token): void
    {
        foreach (['GREENLAKE_MANAGER_ACCESS_TOKEN', 'GREENLAKE_API_TOKEN'] as $key) {
            $_ENV[$key] = $token;
            $_SERVER[$key] = $token;
            putenv($key . '=' . $token);
        }
    }
}
