<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AppMetaApiController extends Controller
{
    public function appConfig(): JsonResponse
    {
        $featureFlags = [
            'books' => $this->featureEnabled('FEATURE_BOOKS', true),
            'borrowing' => $this->featureEnabled('FEATURE_BORROWING', true),
            'wishlist' => $this->featureEnabled('FEATURE_WISHLIST', true),
            'announcements' => $this->featureEnabled('FEATURE_ANNOUNCEMENTS', true),
            'support' => $this->featureEnabled('FEATURE_SUPPORT', true),
            'notifications' => $this->featureEnabled('FEATURE_NOTIFICATIONS', true),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'app' => [
                    'name' => config('app.name', 'OpenShelf'),
                    'version' => (string) env('APP_VERSION', '1.0.0'),
                    'build' => (string) env('APP_BUILD', ''),
                    'environment' => config('app.env', 'production'),
                    'timezone' => config('app.timezone', 'UTC'),
                    'locale' => config('app.locale', 'en'),
                ],
                'theme' => [
                    'default' => (string) env('APP_THEME_DEFAULT', 'system'),
                    'supported' => ['light', 'dark', 'system'],
                ],
                'maintenance' => [
                    'enabled' => app()->isDownForMaintenance(),
                ],
                'feature_flags' => $featureFlags,
                'server_time' => now()->toISOString(),
            ],
        ]);
    }

    public function serverStatus(): JsonResponse
    {
        $checks = [
            'database' => false,
            'storage_writable' => is_writable(storage_path()),
            'cache_writable' => is_writable(base_path('bootstrap/cache')),
        ];

        try {
            DB::select('SELECT 1');
            $checks['database'] = true;
        } catch (\Throwable) {
            $checks['database'] = false;
        }

        $healthy = ! in_array(false, $checks, true);

        return response()->json([
            'success' => $healthy,
            'status' => $healthy ? 'ok' : 'degraded',
            'checks' => $checks,
            'maintenance_mode' => app()->isDownForMaintenance(),
            'timestamp' => now()->toISOString(),
        ], $healthy ? 200 : 503);
    }

    private function featureEnabled(string $key, bool $default): bool
    {
        $raw = env($key);

        if ($raw === null) {
            return $default;
        }

        if (is_bool($raw)) {
            return $raw;
        }

        $value = strtolower((string) $raw);

        return in_array($value, ['1', 'true', 'yes', 'on'], true);
    }
}
