<?php

namespace Modules\Content\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;
use Rdev\MmsUrl\UrlTrait;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * Class Tree
 * @package Modules\Content\Entities
 */
class Tree extends Model
{
    use SoftDeletes, HasSlug, NodeTrait, UrlTrait;

    /**
     * @var string
     */
    protected $table = 'content_tree';

    /**
     * @var array
     */
    protected $fillable = [
        'title',
        'template',
        'redirect',
        'is_active',
        'is_visible',
        'is_submenu_visible',
        'is_home',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'is_active'  => 'boolean',
        'is_visible' => 'boolean',
        'is_home'    => 'boolean',
    ];

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    /**
     * @return array
     */
    public function urlConfig()
    {
        return [
            'slug'      => 'slug',
            'domain_id' => session('domain.id'),
            'locale_id' => session('locale.id'),
            'is_tree'   => true,
            'prefix'    => session('locale.code'),
        ];
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeDomainLocale($query)
    {
        return $query->where('domain_id', session('domain.id'))->where('locale_id', session('locale.id'));
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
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

    /**
     * @param $query
     * @return mixed
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', 1);
    }

    public function scopeSubmenuVisible($query)
    {
        return $query->where('is_submenu_visible', 1);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function contents()
    {
        return $this->hasMany('Modules\Content\Entities\Content', 'tree_id', 'id');
    }
}
