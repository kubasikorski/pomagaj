<?php

namespace Modules\Content\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\FileManager\Entities\Dir;
use Modules\FileManager\Entities\File;
use Rdev\MmsImage\Image;

class ImportPhotos extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'content:import:photos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import photos';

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
        $photos = \DB::connection('joomla')->table('jos_igallery_img')->where('gallery_id', '>', 0)->where('published', 1)->orderBy('id', 'ASC')->get();
        $bar = $this->output->createProgressBar(count($photos));
        $newSubs = substr(str_shuffle(md5(time())), 0, 3);
        foreach ($photos as $photo) {
            // kopia zdjecia
            $dirname = $this->calcDirName($photo->id);
            copy(public_path() . '/oldimages/igallery/original/' . $dirname . '/' . $photo->filename, public_path() . '/uploads/' . $newSubs . '_' . strtolower($photo->filename));
            //
            $file = File::firstOrNew(['id' => $photo->id]);
            $file->id = $photo->id;
            $file->dir_id = $photo->gallery_id;
            $file->created_at = $photo->date;
            $file->hash = substr(str_shuffle(md5(time())), 0, 10);
            $file->file_name = $newSubs . '_' . strtolower($photo->filename);
            $file->original_name = $photo->filename;
            $file->title = null;
            $file->mime_type = mime_content_type(public_path() . '/oldimages/igallery/original/' . $dirname . '/' . $photo->filename);
            $path = pathinfo($file->original_name);
            $file->extension = strtolower($path['extension']);
            $file->size = filesize(public_path() . '/oldimages/igallery/original/' . $dirname . '/' . $photo->filename);
            $file->is_image = 1;
            $file->image_width = null;
            $file->image_height = null;
            $file->save();
            $bar->advance();
        }
        $bar->finish();
    }


    private function calcDirName($fid)
    {
        if ($fid <= 100) {
            $dirname = '1-100';
        } else {
            $floor = floor($fid / 100) * 100;
            $modulo = $fid % $floor;
            if ($modulo != 0) {
                $dirname = (string)($floor + 1) . '-' . (string)($floor + 100);
            } else {
                $dirname = (string)($floor - 99) . '-' . (string)($floor);
            }
        }
        return $dirname;
    }

}
