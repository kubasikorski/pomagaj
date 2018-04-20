<?php

namespace App\Traits;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Rdev\MmsImage\Image;

/**
 * Class Uploadable
 * @package Traits
 */
trait Uploadable
{
    /**
     * @var array
     */
    protected $attributes = [];

    /**
     * @var array
     */
    protected $dir = '';

    /**
     * @var array
     */
    protected static $image_extensions = [
        'jpg',
        'jpeg',
        'png',
        'gif',
    ];

    /**
     * FileManagerFile constructor.
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->setDir();
        $this->setHash();
    }

    /**
     *
     */
    protected function setDir()
    {
        $this->dir = config('filemanager.upload_dir');
    }

    /**
     * @return string
     */
    public function getUploadDirAttribute()
    {
        return public_path($this->dir) . DIRECTORY_SEPARATOR;
    }

    /**
     * @return string
     */
    public function getWebDirAttribute()
    {
        return '/' . $this->dir . '/';
    }

    /**
     * @return null|string
     */
    public function getPathAttribute()
    {
        return null === $this->attributes['file_name'] ? null : $this->getUploadDirAttribute() . $this->attributes['file_name'];
    }

    /**
     * @return null|string
     */
    public function getWebPathAttribute()
    {
        return null === $this->attributes['file_name'] ? null : $this->getWebDirAttribute() . $this->attributes['file_name'];
    }

    /**
     * @return string
     */
    public function getBaseNameAttribute()
    {
        return basename($this->attributes['file_name'], '.' . $this->attributes['extension']);
    }

    /**
     * @param UploadedFile $upload
     * @return $this
     */
    public function upload(UploadedFile $upload)
    {
        $this->setFileName($upload->getClientOriginalName());

        $this->attributes['original_name'] = $upload->getClientOriginalName();
        $this->attributes['mime_type'] = $upload->getClientMimeType();
        $this->attributes['size'] = $upload->getClientSize();

        $upload->move(
            $this->getUploadDirAttribute(),
            $this->attributes['file_name']
        );

        $this->attributes['is_image'] = $this->checkIsImage();

        // jesli to obrazek wiekszy niz 1920x1080 to zmniejszamy
        if ($this->attributes['is_image'] == true) {
            list($width, $height, $type, $attr) = getimagesize($this->getUploadDirAttribute() . '/' . $this->attributes['file_name']);
            if ($width > 1920 || $height > 1080) {
                $image = new Image();
                $image
                    ->open($this->getUploadDirAttribute() . '/' . $this->attributes['file_name'])
                    ->max(1920, 1080)->save($this->getUploadDirAttribute() . '/' . $this->attributes['file_name']);
                $this->attributes['size'] = filesize($this->getUploadDirAttribute() . '/' . $this->attributes['file_name']);
            }
        }

        $this->attributes['title'] = $this->original_name;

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
        $this->attributes['extension'] = isset($path_info['extension']) ? strtolower($path_info['extension']) : null;
        $this->attributes['file_name'] = $this->uniqueFileName(str_slug($path_info['filename']));

        return $this;
    }

    /**
     * @param string $mod_name
     * @param int $append
     * @return string
     */
    private function uniqueFileName($mod_name, $append = 0)
    {
        $unique_name = $mod_name . ($append ? $append : '');
        $file_name = $unique_name . '.' . $this->attributes['extension'];
        $file_path = $this->getUploadDirAttribute() . DIRECTORY_SEPARATOR . $file_name;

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
        $this->attributes['hash'] = substr(str_shuffle(md5(time())), 0, 10);
    }

    /**
     * @return bool
     */
    private function checkIsImage()
    {
        return (bool)exif_imagetype($this->getPathAttribute()) && in_array($this->attributes['extension'], self::$image_extensions);
    }

    /**
     * @param Blueprint $table
     */
    public static function columnsUp(Blueprint $table)
    {
        $table->string('hash')->nullable();
        $table->string('file_name')->nullable();
        $table->string('original_name')->nullable();
        $table->string('title')->nullable();
        $table->string('mime_type')->nullable();
        $table->string('extension')->nullable();
        $table->integer('size')->nullable();
        $table->boolean('is_image')->default(false);
        $table->integer('image_width')->nullable();
        $table->integer('image_height')->nullable();
    }

    /**
     * @param Blueprint $table
     */
    public static function columnsDown(Blueprint $table)
    {
        $table->dropColumn([
            'hash',
            'file_name',
            'original_name',
            'title',
            'mime_type',
            'extension',
            'size',
            'image_width',
            'image_height',
        ]);
    }
}