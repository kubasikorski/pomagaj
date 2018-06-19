<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

/**
 * Class FileManagerFile
 * @package Modules\FileManager\Entities
 */
class FileManagerFile extends Model
{
    const DIR = 'uploads';

    /**
     * @var string
     */download
    protected $table = 'file_manager_files';

    /**
     * @var array
     */
    protected $fillable = [];

    /**
     * @var array
     */
    protected $appends = [
        'web_dir',
        'download',
        'pretty_size',
    ];

    /**
     * FileManagerFile constructor.
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setHash();
    }

    /**
     * @return string
     */
    public function getUploadDirAttribute()
    {
        return public_path(self::DIR).DIRECTORY_SEPARATOR;
    }

    /**
     * @return string
     */
        public function getWebDirAttribute()
    {
        return '/'.self::DIR.'/';
    }

    /**
     * @return null|string
     */
    public function getPathAttribute()
    {
        return null === $this->file_name ? null : $this->getUploadDirAttribute().$this->file_name;
    }

    /**
     * @return null|string
     */
    public function getWebPathAttribute()
    {
        return null === $this->file_name ? null : $this->getWebDirAttribute().$this->file_name;
    }

    /**
     * @return string
     */
    public function getBaseNameAttribute()
    {
        return basename($this->file_name, '.'.$this->extension);
    }

    /**
     * @return string
     */
    public function getDownloadAttribute()
    {
        return route('backend.file-manager.file.download', $this->hash);
    }



    /**
     * @return string
     */
    public function getPrettySizeAttribute()
    {
        return size($this->size);
    }

    /**
     * @param UploadedFile $upload
     * @param null|int $dir_id
     * @return $this
     */
    public function upload(UploadedFile $upload, $dir_id = null)
    {
        $this->setFileName($upload->getClientOriginalName());

        $this->dir_id = $dir_id;
        $this->original_name = $upload->getClientOriginalName();
        $this->mime_type = $upload->getClientMimeType();
        $this->size = $upload->getClientSize();

        $upload->move(
            $this->getUploadDirAttribute(),
            $this->file_name
        );

        $this->is_image = (bool) exif_imagetype($this->getPathAttribute());
        $this->title = $this->original_name;

        $this->save();

        return $this;
    }

    /**
     * @param UploadedFile $upload
     * @return $this|bool
     */
    public function replace(UploadedFile $upload)
    {
        $is_image = (bool) exif_imagetype($upload->getPathname());

        if ($this->is_image && ! $is_image) {
            return false;
        }

        $this->setHash();
        $this->setFileName($upload->getClientOriginalName());
        $this->original_name = $upload->getClientOriginalName();
        $this->size = $upload->getClientSize();
        $this->title = $this->original_name;
        $this->image_height = null;
        $this->image_width = null;

        $upload->move(
            $this->getUploadDirAttribute(),
            $this->file_name
        );

        $this->save();

        return $this;
    }

    /**
     * @param string $file_name
     * @return $this
     */
    public function setFileName($file_name)
    {
        $path_info = pathinfo($file_name);
        $this->extension = isset($path_info['extension']) ? strtolower($path_info['extension']) : null;
        $this->file_name = $this->uniqueFileName(str_slug($path_info['filename']));

        return $this;
    }

    /**
     * @param string $mod_name
     * @param int $append
     * @return string
     */
    private function uniqueFileName($mod_name, $append = 0)
    {
        $unique_name = $mod_name.($append ? $append : '');
        $file_name = $unique_name.'.'.$this->extension;
        $file_path = $this->getUploadDirAttribute().DIRECTORY_SEPARATOR.$file_name;

        if (file_exists($file_path)) {
            return $this->uniqueFileName($mod_name, ++$append);
        }

        return $file_name;
    }

    /**
     *
     */
    private function setHash()
    {
        $this->hash = substr(str_shuffle(md5(time())), 0, 10);
    }
}
