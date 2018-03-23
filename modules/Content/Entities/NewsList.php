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
        'is_active',
    ];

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
