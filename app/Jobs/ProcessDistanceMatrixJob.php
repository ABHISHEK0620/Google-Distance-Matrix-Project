<?php

namespace App\Jobs;

use App\Services\DistanceMatrixService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessDistanceMatrixJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;   // Retry on failure
    public int $timeout = 30;

    protected array $origins;
    protected array $destinations;
    protected int $userId;

    public function __construct(array $origins, array $destinations, int $userId)
    {
        $this->origins = $origins;
        $this->destinations = $destinations;
        $this->userId = $userId;
    }

    /**
     * Handle job
     */
    public function handle(DistanceMatrixService $service)
    {
        try {
            $result = $service->getDistances(
                $this->origins,
                $this->destinations
            );

            // Save result in cache (for polling)
            cache()->put('distance_result', $result, now()->addMinutes(10));

        } catch (\Throwable $e) {

            Log::error('Distance job failed', [
                'error' => $e->getMessage(),
            ]);

            throw $e; // Required for retry
        }
    }
}
