<?php

namespace Modules\Content\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Content
 * @package Modules\Content\Entities
 */
class Content extends Model
{
    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'content_contents';

    /**
     * @var array
     */
    protected $fillable = [
        'title',
        'subtitle',
        'content',
        'params',
        'is_active',
    ];

    protected $appends = ['config'];

    /**
     * @var array
     */
    protected $hidden = [
        'params',
        'controller',
    ];

    /**
     * @param $query
     * @return mixed
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function node()
    {
        return $this->belongsTo('Modules\Content\Entities\Tree', 'tree_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function file()
    {
        return $this->hasOne('Modules\FileManager\Entities\File', 'id', 'file_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function files()
    {
        return $this
            ->belongsToMany('Modules\FileManager\Entities\File', 'content_files', 'content_id', 'file_id')
            ->withPivot(
                'position',
                'title',
                'link_title',
                'link_url'
            )
            ->orderBy('pivot_position', 'asc');
    }

    /**
     * @return string
     */
    public function getControllerAttribute()
    {
        return 'Modules\\Content\\Http\\Controllers\\Types\\' . ucfirst(camel_case($this->type)) . 'Controller';
    }

    /**
     * @param $value
     * @return array
     */
    public function getParamsAttribute($value)
    {
        $controller = $this->controller;
        $params = unserialize($value);

        return array_merge($controller::$params, is_array($params) ? $params : []);
    }

    public function getConfigAttribute()
    {
        return config('content.types.' . $this->type);
    }

    /**
     * @param $value
     * @return string
     */
    public function setParamsAttribute($value)
    {
        $controller = $this->controller;

        return $this->attributes['params'] = serialize(array_merge($controller::$params, is_array($value) ? $value : []));
    }
    public function getHumanDateAttribute(){
        setlocale(LC_TIME, 'sudo dpkg-reconfigure locales');
        \Carbon\Carbon::setLocale('pl');
        $dt = \Carbon\Carbon::parse($this->created_at);
        return $dt->formatLocalized('%A %d %B %Y');
    }

    public function badge($group_id){
        switch($group_id){
            case '2':
                return '<span class="badge nomargin tecza">CER Tęcza</span>';
                break;
            case '1':
                return '<span class="badge nomargin fundacja">FD Pomagaj</span>';
                break;

        }
    }
}
