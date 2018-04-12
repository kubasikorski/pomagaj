<?php

namespace Modules\FileManager\Entities;

use App\Traits\Uploadable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

/**
 * Class File
 * @package Modules\FileManager\Entities
 */
class File extends Model
{
    use Uploadable;

    /**
     * @var string
     */
    protected $table = 'file_manager_files';

    /**
     * @var array
     */
    protected $fillable = ['id'];

    /**
     * @var array
     */
    protected $appends = [
        'web_dir',
        'download',
        'pretty_size',
    ];

    /**
     * @return string
     */
    public function getDownloadAttribute()
    {
        return route('file-manager.file.download', $this->attributes['hash']);
    }

    /**
     * @return string
     */
    public function getPrettySizeAttribute()
    {
        return size($this->attributes['size']);
    }

//    public function getExtensionAttribute()
//    {
//        return $this->attributes['dir_id'];
//    }

    /**
     * @param UploadedFile $upload
     * @return $this|bool
     */
    public function replace(UploadedFile $upload)
    {
        $is_image = (bool) exif_imagetype($upload->getPathname());

        if ($this->attributes['is_image'] && ! $is_image) {
            return false;
        }

        $this->setHash();
        $this->setFileName($upload->getClientOriginalName());
        $this->attributes['original_name'] = $upload->getClientOriginalName();
        $this->attributes['size'] = $upload->getClientSize();
        $this->attributes['title'] = $this->attributes['original_name'];
        $this->attributes['image_height'] = null;
        $this->attributes['image_width'] = null;

        $upload->move(
            $this->getUploadDirAttribute(),
            $this->attributes['file_name']
        );

        $this->save();

        return $this;
    }
}
