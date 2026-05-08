<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:cleanup {--days=30} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete old completed tasks';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');

        if (! $this->option('force')) {
            if (! $this->confirm("Delete tasks older than {$days} days?")) {
                return self::FAILURE;
            }
        }

        $deleted = Task::where('created_at', '<', now()->subDays($days))->delete();

        $this->info("Deleted {$deleted} tasks.");

        return self::SUCCESS;
    }
}
