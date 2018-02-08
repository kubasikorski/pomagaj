<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Class Grants
 * @package App\Console\Commands
 */
class Grants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mms:grants {--clear}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import grants';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(\App\Services\Grants $grants)
    {
        $grants->import($this->option('clear'));

        $this->info('Grants has been imported!');
    }
}
