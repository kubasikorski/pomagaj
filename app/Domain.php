<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Domain
 * @package App
 */
class Domain extends Model
{
    /**
     * @var
     */
    protected $table = 'domains';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'domain',
        'subdomains',
        'is_active',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function locales()
    {
        return $this->belongsToMany('App\Locale', 'domain_locales', 'domain_id', 'locale_id')->withPivot('id', 'is_active', 'is_visible');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLocalesByIdAttribute()
    {
        return $this->locales->keyBy('id');
    }
}
