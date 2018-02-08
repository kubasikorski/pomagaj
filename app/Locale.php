<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Locale
 * @package App
 */
class Locale extends Model
{
    /**
     * @var string
     */
    protected $table = 'locales';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'code',
        'is_active',
    ];

    /**
     * @param $query
     * @return mixed
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
