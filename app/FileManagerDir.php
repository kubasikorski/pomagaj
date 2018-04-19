<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

/**
 * Class FileManagerDir
 * @package Modules\FileManager\Entities
 */
class FileManagerDir extends Model
{
    use NodeTrait;

    /**
     * @var string
     */
    protected $table = 'file_manager_dirs';

    /**
     * @var array
     */
    protected $fillable = [];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function files()
    {
        return $this->hasMany('App\FileManagerFile', 'dir_id', 'id');
    }
}
