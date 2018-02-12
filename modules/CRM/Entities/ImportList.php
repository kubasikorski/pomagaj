<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class ImportList
 * @package Modules\CRM\Entities
 */
class ImportList extends Model
{
    //use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'import_list';

    /**
     * @var array
     */
    protected $fillable = [

    ];


}