<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class KidsDocuments
 * @package Modules\CRM\Entities
 */
class KidsDocuments extends Model
{
    //use SoftDeletes;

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


    public function kid()
    {
        return $this->hasOne('Modules\CRM\Entities\Kids', 'id', 'kid_id');
    }


}