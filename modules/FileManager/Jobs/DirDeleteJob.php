<?php

namespace Modules\FileManager\Jobs;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Modules\FileManager\Entities\Dir;
use Modules\FileManager\Entities\File;

/**
 * Class DirDeleteJob
 * @package Modules\FileManager\Jobs
 */
class DirDeleteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels, Queueable;

    /**
     * @var Dir
     */
    private $dir;

    /**
     * Create a new job instance.
     */
    public function __construct(Dir $dir)
    {
        $this->dir = $dir;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        /** @var File $file */
        foreach ($this->dir->files as $file) {
            $file->delete();
        }

        /** @var Dir $descendant */
        foreach ($this->dir->descendants as $descendant) {
            $descendant->delete();
        }
    }
}
