<?php

namespace Modules\Content\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Content
 * @package Modules\Content\Entities
 */
class NewsList extends Model
{
    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'news_list';

    /**
     * @var array
     */
    protected $fillable = [
        'title',
        'date',
        'group_id',
        'read_more_url',
        'content',
        'params',
        'file_id',
        'is_active',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function file()
    {
        return $this->hasOne('Modules\FileManager\Entities\File', 'id', 'file_id');
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function group()
    {
        return $this->belongsTo('Modules\Content\Entities\NewsGroups', 'group_id', 'id');
    }

}
