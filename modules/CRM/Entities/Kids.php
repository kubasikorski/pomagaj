<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Tree
 * @package Modules\Content\Entities
 */
class Kids extends Model
{
    //use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'kids';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'surname',
        'email',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'is_active'  => 'boolean',
        'is_visible' => 'boolean',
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
     * @param $query
     * @return mixed
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', 1);
    }

    public function user()
    {
        return $this->hasOne('App\User', 'kid_id', 'id');
    }


}
