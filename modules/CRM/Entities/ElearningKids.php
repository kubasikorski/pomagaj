<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class KidsCertificates
 * @package Modules\CRM\Entities
 */
class ElearningKids extends Model
{
    //use SoftDeletes;
    /**
     * @var string
     */
    protected $table = 'elearning_kids';


    public function tree()
    {
        return $this->hasOne('Modules\Content\Entities\Tree', 'id', 'content_tree_id');
    }
    public function kid()
    {
        return $this->hasOne('Modules\CRM\Entities\Kids', 'id', 'kid_id');
    }


}