<?php

namespace Modules\Content\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Content
 * @package Modules\Content\Entities
 */
class ContentFiles extends Model
{
    /**
     * @var string
     */
    protected $table = 'content_files';

    /**
     * @var array
     */
    protected $fillable = [
        'content_id',
        'file_id',
    ];

}
