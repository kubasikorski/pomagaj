<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class KidsCertificates
 * @package Modules\CRM\Entities
 */
class KidsCertificates extends Model
{
    //use SoftDeletes;
    use LogsActivity;
    /**
     * @var string
     */
    protected $table = 'kids_certificates_of_disability';

    /**
     * @var array
     */
    protected $fillable = [
        'certificate_date',
        'certificate_name',
        'certificate_description',
        'begin_date',
        'end_date',
        'kid_id',
    ];
    protected static $logAttributes = ['*'];

    public function kid()
    {
        return $this->hasOne('Modules\CRM\Entities\Kids', 'id', 'kid_id');
    }


}