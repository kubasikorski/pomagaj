<?php

namespace Modules\FileManager\Listeners;

use Modules\FileManager\Entities\File;
use Modules\FileManager\Jobs\FileDeleteJob;
use Modules\FileManager\Jobs\FileCreateThumbsJob;
use Rdev\MmsImage\Image;

/**
 * Class FileObserver.
 * @package App\Listeners
 */
class FileObserver
{
    /**
     * @param File $file
     */
    public function creating(File $file)
    {
        $this->createThumbs($file);
    }

    /**
     * @param File $file
     */
    public function updating(File $file)
    {
        if ($file->isDirty('hash')) {
            $this->deleteThumbs($file->upload_dir, $file->getOriginal('file_name'));

            if ($file->is_image) {
                $this->createThumbs($file);
            }
        }
    }

    /**
     * @param File $file
     */
    public function deleted(File $file)
    {
        $this->deleteThumbs($file->upload_dir, $file->file_name);
    }

    /**
     * @param $file
     */
    private function createThumbs($file)
    {
        if ($file->is_image && $file->image_width == null) {
            $image = new Image();
            $image
                ->open($file->path)
                ->fit(360, 270, '#ffffff')
                ->save($file->upload_dir.'/thumb_'.$file->file_name)
                ->width(400, null)
                ->save($file->upload_dir.'/preview_'.$file->file_name);

            $file->image_width = $image->getWidth();
            $file->image_height = $image->getHeight();
        }
    }

    /**
     * @param string $upload_dir
     * @param string $file_name
     */
    private function deleteThumbs($upload_dir, $file_name)
    {
        $paths = [
            $upload_dir.$file_name,
            $upload_dir.'thumb_'.$file_name,
            $upload_dir.'preview_'.$file_name,
        ];

        \Illuminate\Support\Facades\File::delete($paths);
    }

}