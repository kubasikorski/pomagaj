<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Class TranslationsImport
 * @package App\Console\Commands
 */
class TranslationsImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mms:translations:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import translations.';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @param \App\Services\Translations $translations
     * @return mixed
     */
    public function handle(\App\Services\Translations $translations)
    {
        $translations->import();

        $this->info('Translations has been imported!');
    }
}
