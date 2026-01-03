<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\RequestException;


class DistanceMatrixService
{
    /**
     * Call Google Distance Matrix API
     */
    public function getDistances(array $origins, array $destinations): array
    {
        // Cache key to reduce API cost
        $cacheKey = 'dm_' . md5(json_encode([$origins, $destinations]));

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($origins, $destinations) {

            try {
                $response = Http::retry(2, 200)
                    ->timeout(10)
                    ->throw() // ✅ Converts HTTP errors to exceptions
                    ->get('https://maps.googleapis.com/maps/api/distancematrix/json', [
                        'origins' => implode('|', $origins),
                        'destinations' => implode('|', $destinations),
                        'key' => config('services.google.maps_api_key'),
                    ]);

                $json = $response->json();

                // Google API-level validation
                if (($json['status'] ?? '') !== 'OK') {
                    throw new \Exception(
                        $json['error_message'] ?? 'Invalid Google Distance Matrix request'
                    );
                }

                return $this->parseResponse($json, $origins, $destinations);

            } catch (RequestException $e) {

                $status = optional($e->response)->status();

                if ($status === 403) {
                    throw new \Exception('Access denied (Invalid API key or billing issue)');
                }

                if ($status === 429) {
                    throw new \Exception('Rate limit exceeded');
                }

                throw new \Exception('Google API unavailable');

            } catch (\Throwable $e) {
                throw new \Exception('Distance service failed: ' . $e->getMessage());
            }
        });
    }

    /**
     * Convert API response to clean structure
     */
    private function parseResponse(array $json, array $origins, array $destinations): array
    {
        $result = [];

        foreach ($json['rows'] as $i => $row) {
            foreach ($row['elements'] as $j => $element) {

                if (($element['status'] ?? '') !== 'OK') {
                    $result[] = [
                        'origin' => $origins[$i],
                        'destination' => $destinations[$j],
                        'error' => 'Invalid address or route not found',
                    ];
                    continue;
                }

                $result[] = [
                    'origin' => $origins[$i],
                    'destination' => $destinations[$j],
                    'distance' => $element['distance']['text'],
                    'duration' => $element['duration']['text'],
                ];
            }
        }

        return $result;
    }
}
