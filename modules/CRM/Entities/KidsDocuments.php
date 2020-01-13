<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class KidsDocuments
 * @package Modules\CRM\Entities
 */
class KidsDocuments extends Model
{
    //use SoftDeletes;
    use LogsActivity;
    /**
     * @var string
     */
    protected $table = 'kids_documents';

    /**
     * @var array
     */
    protected $fillable = [
        'document_name',
        'document_file',
        'kid_id',
    ];
    protected static $logAttributes = ['*'];

    public function kid()
    {
        return $this->hasOne('Modules\CRM\Entities\Kids', 'id', 'kid_id');
    }


}