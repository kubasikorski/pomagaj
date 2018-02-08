<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Class BackendGrant
 * @package App
 */
class BackendGrant extends Model
{
    const TYPE_MODULE = 'module';
    const TYPE_MODEL = 'model';
    const TYPE_GRANT = 'grant';

    /**
     * @var string
     */
    protected $table = 'backend_grants';

    /**
     * @var array
     */
    protected $fillable = [
        'parent_id',
        'type',
        'name',
        'slug',
    ];

    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * @param $query
     * @return mixed
     */
    public function scopeModule($query)
    {
        return $query->where('type', self::TYPE_MODULE);
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeGranted($query)
    {
        if (! \Auth::user()->is_admin) {
            return $query->whereIn('id', array_keys(session()->get('grants')));
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children()
    {
        return $this->hasMany('App\BackendGrant', 'parent_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function models()
    {
        return $this->children()->where('type', self::TYPE_MODEL);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function grants()
    {
        return $this->children()->where('type', self::TYPE_GRANT);
    }
}
