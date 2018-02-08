<?php

namespace Modules\FileManager\Listeners;

use Modules\FileManager\Entities\Dir;
use Modules\FileManager\Jobs\DirDeleteJob;

/**
 * Class DirObserver
 * @package Modules\FileManager\Listeners
 */
class DirObserver
{
    /**
     * @param Dir $dir
     */
    public function deleting(Dir $dir)
    {
        DirDeleteJob::dispatch($dir);
    }
}
