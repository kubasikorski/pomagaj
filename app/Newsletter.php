<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Locale
 * @package App
 */
class Newsletter extends Model
{
    /**
     * @var string
     */
    protected $table = 'newsletter';

    /**
     * @var array
     */
    protected $fillable = [
        'email',
        'token',
        'is_confirmed',
    ];

    /**
     * @param $query
     * @return mixed
     */
    public function scopeConfirmed($query)
    {
        return $query->where('is_confirmed', true);
    }
}
