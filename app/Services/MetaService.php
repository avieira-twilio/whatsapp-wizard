<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class MetaService
{
    private string $appId;
    private string $appSecret;
    private string $graphVersion;

    public function __construct()
    {
        $this->appId        = config('meta.app_id');
        $this->appSecret    = config('meta.app_secret');
        $this->graphVersion = config('meta.graph_version', 'v21.0');
    }

    /**
     * Exchange the short-lived code from Embedded Signup for a long-lived token,
     * then retrieve the WABA ID and phone number ID from the token's permissions.
     *
     * @return array{waba_id: string, phone_number_id: string, access_token: string}|array{error: string}
     */
    public function exchangeToken(string $code): array
    {
        try {
            // 1. Exchange code for short-lived user token
            $tokenResponse = Http::get("https://graph.facebook.com/{$this->graphVersion}/oauth/access_token", [
                'client_id'     => $this->appId,
                'client_secret' => $this->appSecret,
                'code'          => $code,
            ])->throw()->json();

            $userToken = $tokenResponse['access_token'];

            // 2. Exchange for long-lived system user token
            $longLivedResponse = Http::get("https://graph.facebook.com/{$this->graphVersion}/oauth/access_token", [
                'grant_type'        => 'fb_exchange_token',
                'client_id'         => $this->appId,
                'client_secret'     => $this->appSecret,
                'fb_exchange_token' => $userToken,
            ])->throw()->json();

            $longLivedToken = $longLivedResponse['access_token'];

            // 3. Retrieve the shared WABA from the token's debug info
            $debugInfo = Http::get("https://graph.facebook.com/{$this->graphVersion}/debug_token", [
                'input_token'  => $longLivedToken,
                'access_token' => "{$this->appId}|{$this->appSecret}",
            ])->throw()->json();

            $granularScopes = collect($debugInfo['data']['granular_scopes'] ?? []);
            $wabaScope = $granularScopes->firstWhere('scope', 'whatsapp_business_management');
            $wabaId = $wabaScope['target_ids'][0] ?? null;

            if (! $wabaId) {
                return ['error' => 'No WhatsApp Business Account found in token scopes.'];
            }

            // 4. Get the phone number IDs for this WABA
            $phoneNumbers = Http::get(
                "https://graph.facebook.com/{$this->graphVersion}/{$wabaId}/phone_numbers",
                ['access_token' => $longLivedToken]
            )->throw()->json();

            $phoneNumberId = $phoneNumbers['data'][0]['id'] ?? null;

            return [
                'waba_id'         => $wabaId,
                'phone_number_id' => $phoneNumberId,
                'access_token'    => $longLivedToken,
            ];
        } catch (RequestException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Fetch WABA details from Meta Graph API.
     */
    public function getWabaDetails(string $wabaId, string $accessToken): array
    {
        try {
            return Http::get(
                "https://graph.facebook.com/{$this->graphVersion}/{$wabaId}",
                [
                    'fields'       => 'id,name,currency,timezone_id',
                    'access_token' => $accessToken,
                ]
            )->throw()->json();
        } catch (RequestException $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
