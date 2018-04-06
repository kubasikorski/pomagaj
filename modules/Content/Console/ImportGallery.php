<?php

namespace Modules\Content\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\FileManager\Entities\Dir;
use Modules\FileManager\Entities\File;
use Rdev\MmsImage\Image;

class ImportGallery extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'content:import:gallery';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import gallery';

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
        $this->getJoomlaNode(0);
    }

    private final function getJoomlaNode($jparent = 0)
    {
        $gallery = \DB::connection('joomla')->table('jos_igallery')->where('published', 1)->orderBy('id', 'ASC')->where('parent', $jparent)->get();
        foreach ($gallery as $item) {
            $dir = Dir::firstOrNew(['id' => $item->id]);
            $dir->id = $item->id;
            $dir->name = $item->name;
            $dir->created_at = $item->date;
            $dir->save();
            if ($parent = Dir::find($item->parent)) {
                $dir->appendToNode($parent)->save();
            }
            $kids = \DB::connection('joomla')->table('jos_igallery')->where('published', 1)->where('parent', $item->id)->count();
            if ($kids > 0) {
                $this->getJoomlaNode($item->id);
            }
        }
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */

}
