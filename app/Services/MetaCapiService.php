<?php

namespace App\Services;

use App\Models\MarketingSetting;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MetaCapiService
{
    public static function generateEventId(string $prefix = 'evt'): string
    {
        return $prefix.'_'.Str::uuid()->toString();
    }

    /**
     * Persist guest customer details in session and a 90-day cookie to improve EMQ.
     *
     * @param  array<string, mixed>  $data
     */
    public static function rememberGuestCustomer(array $data): void
    {
        $request = request();
        $hasSession = $request->hasSession() && $request->session()->isStarted();
        $cookieGuest = json_decode((string) $request->cookie('meta_guest_info', '{}'), true) ?: [];

        $guestData = array_filter([
            'name' => $data['name'] ?? ($hasSession ? session('meta_guest.name') : null) ?? ($cookieGuest['name'] ?? null),
            'phone' => $data['phone'] ?? ($hasSession ? session('meta_guest.phone') : null) ?? ($cookieGuest['phone'] ?? null),
            'email' => $data['email'] ?? ($hasSession ? session('meta_guest.email') : null) ?? ($cookieGuest['email'] ?? null),
            'city' => $data['city'] ?? ($hasSession ? session('meta_guest.city') : null) ?? ($cookieGuest['city'] ?? null),
            'address' => $data['address'] ?? ($hasSession ? session('meta_guest.address') : null) ?? ($cookieGuest['address'] ?? null),
        ]);

        if ($hasSession) {
            session(['meta_guest' => $guestData]);
        }

        Cookie::queue('meta_guest_info', json_encode($guestData), 60 * 24 * 90);
    }

    /**
     * Normalize Bangladeshi phone numbers (including Bangla digits, +880, spaces) to 8801XXXXXXXXX.
     */
    public static function normalizeBdPhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $banglaDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $phone = str_replace($banglaDigits, $englishDigits, $phone);

        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($digits, '008801') && strlen($digits) === 15) {
            return substr($digits, 2);
        }

        if (str_starts_with($digits, '88001') && strlen($digits) === 14) {
            return '88'.substr($digits, 3);
        }

        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            return '88'.$digits;
        }

        if (str_starts_with($digits, '1') && strlen($digits) === 10) {
            return '880'.$digits;
        }

        return $digits ?: null;
    }

    /**
     * Build SHA-256 hashed Meta user_data payload for both guests and authenticated users.
     *
     * @param  array<string, mixed>  $customerOverride
     * @return array<string, mixed>
     */
    public static function buildUserData(array $customerOverride = []): array
    {
        $request = request();
        $hasSession = $request->hasSession() && $request->session()->isStarted();
        $user = $hasSession ? auth()->user() : null;

        $externalId = $request->cookie('_guest_ext_id') ?? ($hasSession ? session('meta_external_id') : null);
        if (! $externalId) {
            $externalId = 'guest_'.Str::uuid()->toString();
            if ($hasSession) {
                session(['meta_external_id' => $externalId]);
            }
            Cookie::queue('_guest_ext_id', $externalId, 60 * 24 * 365);
        }

        $cookieGuest = json_decode((string) $request->cookie('meta_guest_info', '{}'), true) ?: [];
        $sessionGuest = $hasSession ? (session('meta_guest', []) ?: []) : [];

        $rawPhone = $customerOverride['phone']
            ?? $sessionGuest['phone']
            ?? $cookieGuest['phone']
            ?? ($user->phone ?? null);

        $rawEmail = $customerOverride['email']
            ?? $sessionGuest['email']
            ?? $cookieGuest['email']
            ?? ($user->email ?? null);

        $rawName = $customerOverride['name']
            ?? $sessionGuest['name']
            ?? $cookieGuest['name']
            ?? ($user->name ?? null);

        $rawCity = $customerOverride['city']
            ?? $sessionGuest['city']
            ?? $cookieGuest['city']
            ?? null;

        $normalizedPhone = self::normalizeBdPhone($rawPhone);

        $fbp = $customerOverride['fbp'] ?? $request->cookie('_fbp');
        $fbc = $customerOverride['fbc'] ?? $request->cookie('_fbc') ?? ($hasSession ? session('meta_fbc') : null);

        if (! $fbc && $request->has('fbclid')) {
            $fbc = 'fb.1.'.time().'.'.$request->query('fbclid');
            if ($hasSession) {
                session(['meta_fbc' => $fbc]);
            }
            Cookie::queue('_fbc', $fbc, 60 * 24 * 90);
        }

        $firstName = null;
        $lastName = null;
        if ($rawName) {
            $parts = preg_split('/\s+/', strtolower(trim((string) $rawName)), 2);
            $firstName = $parts[0] ?? null;
            $lastName = $parts[1] ?? null;
        }

        $clientIp = $request->ip();
        if ($clientIp === '::1' || $clientIp === '127.0.0.1') {
            $clientIp = '103.108.140.1';
        }

        $userData = [
            'client_ip_address' => $clientIp,
            'client_user_agent' => $request->userAgent(),
            'external_id' => [hash('sha256', (string) ($user ? 'user_'.$user->id : $externalId))],
            'country' => [hash('sha256', 'bd')],
        ];

        if ($normalizedPhone) {
            $userData['ph'] = [hash('sha256', $normalizedPhone)];
        }
        if ($rawEmail) {
            $userData['em'] = [hash('sha256', strtolower(trim((string) $rawEmail)))];
        }
        if ($firstName) {
            $userData['fn'] = [hash('sha256', $firstName)];
        }
        if ($lastName) {
            $userData['ln'] = [hash('sha256', $lastName)];
        }
        if ($rawCity) {
            $cleanCity = strtolower((string) preg_replace('/[^a-zA-Z]/', '', (string) $rawCity));
            if ($cleanCity) {
                $userData['ct'] = [hash('sha256', $cleanCity)];
            }
        }
        if ($fbp) {
            $userData['fbp'] = $fbp;
        }
        if ($fbc) {
            $userData['fbc'] = $fbc;
        }

        return $userData;
    }

    /**
     * Send a Server-Side Conversion API event to Meta Graph API v21.0.
     *
     * @param  array<string, mixed>  $customData
     * @param  array<string, mixed>  $customerData
     * @return array<string, mixed>
     */
    public static function sendEvent(
        string $eventName,
        array $customData = [],
        ?string $eventId = null,
        array $customerData = [],
        ?string $sourceUrl = null,
        ?string $fbp = null,
        ?string $fbc = null
    ): array {
        $settings = MarketingSetting::current();

        if (! $settings->is_capi_enabled || empty($settings->pixel_id) || empty($settings->capi_token)) {
            return ['success' => false, 'message' => 'CAPI is disabled or Pixel ID / Token missing.'];
        }

        $eventId = $eventId ?: self::generateEventId(strtolower($eventName));

        if ($fbp && empty($customerData['fbp'])) {
            $customerData['fbp'] = $fbp;
        }
        if ($fbc && empty($customerData['fbc'])) {
            $customerData['fbc'] = $fbc;
        }

        if (! empty(array_diff_key($customerData, ['fbp' => 1, 'fbc' => 1]))) {
            self::rememberGuestCustomer($customerData);
        }

        $request = request();
        $resolvedSourceUrl = $sourceUrl
            ?: $request->input('source_url')
            ?: $request->headers->get('referer')
            ?: url()->current();

        $eventPayload = [
            'event_name' => $eventName,
            'event_time' => time(),
            'event_id' => $eventId,
            'action_source' => 'website',
            'event_source_url' => $resolvedSourceUrl,
            'user_data' => self::buildUserData($customerData),
        ];

        if (! empty($customData)) {
            $eventPayload['custom_data'] = $customData;
        }

        $body = [
            'data' => [$eventPayload],
        ];

        if (! empty($settings->test_event_code)) {
            $body['test_event_code'] = trim($settings->test_event_code);
        }

        try {
            $endpoint = 'https://graph.facebook.com/v21.0/'.trim($settings->pixel_id).'/events?access_token='.trim($settings->capi_token);

            $http = Http::timeout(5)->connectTimeout(3);
            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($endpoint, $body);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'event_id' => $eventId,
                    'response' => $response->json(),
                ];
            }

            Log::warning('Meta CAPI Error: '.$response->body());

            return [
                'success' => false,
                'event_id' => $eventId,
                'message' => $response->json('error.message') ?? 'Meta API rejected the request.',
                'details' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error('Meta CAPI Exception: '.$e->getMessage());

            return [
                'success' => false,
                'event_id' => $eventId,
                'message' => $e->getMessage(),
            ];
        }
    }
}
