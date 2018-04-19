<?php

namespace Modules\Content\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Content
 * @package Modules\Content\Entities
 */
class Option extends Model
{
    /**
     * @var string
     */
    protected $table = 'content_options';

    /**
     * @var array
     */
    public static $header_style = [
        'white'             => 'czarny',
        'white transparent' => 'czarny przezroczysty',
        'black'             => 'biały',
        'black transparent' => 'biały przezroczysty',
    ];

    /**
     * @var array
     */
    public static $footer_style = [
        'black'             => 'biały',
        'black transparent' => 'biały przezroczysty',
        'white'             => 'czarny',
        'white transparent' => 'czarny przezroczysty',
        'blank'             => 'bez stopki',
    ];

    /**
     * @var array
     */
    protected $fillable = [
        'value',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function file()
    {
        return $this->hasOne('Modules\FileManager\Entities\File', 'id', 'value');
    }
}