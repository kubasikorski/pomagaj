<?php

namespace Modules\Content\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Content
 * @package Modules\Content\Entities
 */
class NewsGroups extends Model
{
    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'news_groups';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'title',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function news()
    {
        return $this->hasMany('Modules\Content\Entities\NewsList', 'group_id', 'id');
    }
}
