<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class TrashAutoDelete implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Task::onlyTrashed()->where('deleted_at', '<', now()->subDays(30))
            ->chunkById(100, function ($tasks) {
            $tasks->each->forceDelete();
        });
    }
}
