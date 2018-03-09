<?php

namespace App;

use App\Notifications\BackendResetPasswordNotification;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class BackendUser
 * @package App
 */
class BackendUser extends Authenticatable
{
    use Notifiable, SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'backend_users';

    /**
     * @var array
     */
    protected $fillable = [
        'username',
        'is_active',
        'password_expiration_date',
        'email',
        'password',
    ];

    /**
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @param string $token
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new BackendResetPasswordNotification($token, 'backend.password.reset.token'));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function grants()
    {
        return $this->belongsToMany('App\BackendGrant', 'backend_user_grants', 'user_id', 'grant_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function locales()
    {
        return $this->belongsToMany('App\Locale', 'backend_user_locales', 'user_id', 'locale_id');
    }

    /**
     * @return array
     */
    public function getGrantsArrayAttribute()
    {
        return $this->grants()->pluck('backend_grants.id')->all();
    }

    /**
     * @return string
     */
    public function getNameAttribute()
    {
        if ($this->first_name || $this->last_name) {
            return trim($this->first_name.' '.$this->last_name);
        }

        return $this->username;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function getAllowedLocalesAttribute()
    {
        return (
            $this->is_admin
            ? Locale::get(['id', 'name', 'code'])
            : $this->locales()->get(['id', 'name', 'code'])
        )->keyBy('id');
    }
}
