<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Project;

class ProcessTaskReport implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Project $project)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $summary =[
            'total' => $this->project->tasks()->count(),
            'completed' => $this->project->tasks()->where('status', 'completed')->count(),
            'pending' => $this->project->tasks()->where('status', 'pending')->count(),
            'in_progress' => $this->project->tasks()->where('status', 'in_progress')->count(),
        ];

        Log::info('Project task report generated', [
            'project_id' => $this->project->id,
            'summary' => $summary,
        ]);
    }
}
