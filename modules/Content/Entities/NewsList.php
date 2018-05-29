<?php

namespace Modules\Content\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Content
 * @package Modules\Content\Entities
 */
class NewsList extends Model
{
    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'news_list';

    /**
     * @var array
     */
    protected $fillable = [
        'title',
        'date',
        'group_id',
        'read_more_url',
        'content',
        'short_content',
        'params',
        'file_id',
        'is_active',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function file()
    {
        return $this->hasOne('Modules\FileManager\Entities\File', 'id', 'file_id');
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function getHumanDateAttribute()
    {
        setlocale(LC_TIME, 'sudo dpkg-reconfigure locales');
        \Carbon\Carbon::setLocale('pl');
        $dt = \Carbon\Carbon::parse($this->date);
        return $dt->formatLocalized('%A %d %B %Y');
    }

    public function getBadgeAttribute()
    {
        switch ($this->group->slug) {
            case 'cer-tecza':
                return '<a href="/' . \Route::current()->any . '?g=' . $this->group->slug . '"><span class="badge tecza">CER Tęcza</span></a>';
                break;
            case 'fundacja-dzieciom-pomagaj':
                return '<a href="/' . \Route::current()->any . '?g=' . $this->group->slug . '"><span class="badge fundacja">FD Pomagaj</span></a>';
                break;

        }
    }

    public function getReadMoreAttribute()
    {
        if ($this->read_more_url != '') {
            return 'href="' . $this->read_more_url . '"';
        } elseif ($this->content != '') {
            return 'href="/pl/aktualnosci#news-' . $this->id . '" class="news_read_more" data-newsid="' . $this->id . '" href="#"';
        } else {
            return 'href="#"';
        }
    }

    public function getReadMoreHomeAttribute()
    {
        if ($this->read_more_url != '') {
            return 'href="' . $this->read_more_url . '"';
        } elseif ($this->content != '') {
            return 'href="/pl/aktualnosci#news-' . $this->id . '"';
        } else {
            return 'href="/pl/aktualnosci"';
        }
    }

    public function getBadgeThumbAttribute()
    {
        switch ($this->group->slug) {
            case 'fundacja-dzieciom-pomagaj':
                return '/frontend/images/thumb_pomagaj.png';
                break;
            case 'cer-tecza':
                return '/frontend/images/thumb_tecza.png';
                break;

        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function group()
    {
        return $this->belongsTo('Modules\Content\Entities\NewsGroups', 'group_id', 'id');
    }

}
