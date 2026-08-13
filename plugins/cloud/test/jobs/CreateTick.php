<?php namespace Cloud\Test\Jobs;

use Cloud\Test\Models\Tick;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * CreateTick Job
 */
class CreateTick implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * handle the job.
     */
    public function handle(): void
    {
        // 200 ms pause
        usleep(200_000);

        // 5 % chance of failure
        if (mt_rand(1, 20) === 1) {
            Log::warning('CreateTick job failed randomly.');
            throw new \Exception('Random failure in CreateTick job');
        }

        Tick::create();
    }
}
