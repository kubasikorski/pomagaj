<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class ImportList
 * @package Modules\CRM\Entities
 */
class Transactions extends Model
{
    //use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'transactions';
    protected $appends = ['kidname'];
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'dowod_ksiegowy',
        'data_operacji'
    ];

    public function kid()
    {
        return $this->hasOne('Modules\CRM\Entities\Kids', 'id', 'kid_id');
    }

    public function getKidNameAttribute()
    {
        return $this->kid->surname.' '.$this->kid->name;
    }

}