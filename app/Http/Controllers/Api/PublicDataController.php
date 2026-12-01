<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BmkgPublicDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PublicDataController extends Controller
{
    public function __construct(private readonly BmkgPublicDataService $bmkg) {}

    /** GET /api/v1/public/weather/forecast?adm4=xx.xx.xx.xxxx */
    public function forecast(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'adm4' => ['required', 'string', 'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/'],
        ]);

        try {
            return response()->json($this->bmkg->forecast($validated['adm4']));
        } catch (Throwable $exception) {
            Log::warning('BMKG forecast request failed.', [
                'adm4' => $validated['adm4'],
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->upstreamError('Prakiraan cuaca BMKG belum dapat diambil. Coba kembali beberapa saat lagi.');
        }
    }

    /** GET /api/v1/public/weather/alerts */
    public function alerts(): JsonResponse
    {
        try {
            return response()->json($this->bmkg->alertsForJember());
        } catch (Throwable $exception) {
            Log::warning('BMKG alert request failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->upstreamError('Peringatan BMKG belum dapat diperiksa. Status wilayah belum dapat dipastikan.');
        }
    }

    /** GET /api/v1/public/earthquakes/latest */
    public function latestEarthquake(): JsonResponse
    {
        try {
            return response()->json($this->bmkg->latestEarthquake());
        } catch (Throwable $exception) {
            Log::warning('BMKG latest earthquake request failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->upstreamError('Data gempabumi terbaru BMKG belum dapat diambil.');
        }
    }

    /** GET /api/v1/public/earthquakes/m5 */
    public function earthquakesM5(): JsonResponse
    {
        try {
            return response()->json($this->bmkg->earthquakesM5());
        } catch (Throwable $exception) {
            Log::warning('BMKG M5 earthquake request failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->upstreamError('Daftar gempabumi M5.0+ BMKG belum dapat diambil.');
        }
    }

    /** GET /api/v1/public/earthquakes/felt */
    public function feltEarthquakes(): JsonResponse
    {
        try {
            return response()->json($this->bmkg->feltEarthquakes());
        } catch (Throwable $exception) {
            Log::warning('BMKG felt earthquake request failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->upstreamError('Daftar gempabumi dirasakan BMKG belum dapat diambil.');
        }
    }

    private function upstreamError(string $message): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'source' => 'BMKG',
            'message' => $message,
        ], 502);
    }
}
