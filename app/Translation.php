<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Translation
 * @package App
 */
class Translation extends Model
{
    /**
     * @var string
     */
    protected $table = 'translations';

    /**
     * @var array
     */
    protected $fillable = [
        'backend',
        'locale',
        'md5',
        'key',
        'value',
    ];
}
