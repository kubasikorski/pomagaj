<?php

namespace Modules\Content\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\Content\Entities\NewsList;

class ImportNews extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'content:import:news';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import news';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // cer = 3 na 2 / fundacja = 40 na 1
        $news = \DB::connection('joomla')->table('jos_content')->whereIn('catid', [3, 40])->get();
        foreach ($news as $item) {
            $NewsList = NewsList::firstOrNew(['id' => $item->id]);
            $NewsList->id = $item->id;
            $NewsList->date = $item->created;
            $item->fulltext = str_replace("images/", "/oldimages/", $item->fulltext);
            $item->introtext = str_replace("images/", "/oldimages/", $item->introtext);
            $NewsList->content = ($item->fulltext != '' ? $item->fulltext : $item->introtext);
            $NewsList->is_active = 1;
            $NewsList->created_at = $item->created;
            $NewsList->title = $item->title;
            $NewsList->group_id = ($item->catid == 3 ? 2 : 1);
            $NewsList->save();
        }
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */

}
