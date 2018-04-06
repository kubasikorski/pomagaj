<?php

namespace Modules\FileManager\Entities;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class Dir extends Model
{
    use NodeTrait;

    /**
     * @var string
     */
    protected $table = 'file_manager_dirs';

    /**
     * @var array
     */
    protected $fillable = ['id'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function files()
    {
        return $this->hasMany('Modules\FileManager\Entities\File', 'dir_id', 'id');
    }
}
