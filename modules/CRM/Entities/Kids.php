<?php

namespace Modules\CRM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Modules\Content\Entities\Tree;

/**
 * Class Kids
 * @package Modules\CRM\Entities
 */
class Kids extends Model
{
    //use SoftDeletes;
    use LogsActivity;

    /**
     * @var string
     */
    protected $table = 'kids';

    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'surname',
        'birth_date',
        'join_date',
        'contract_expiration_date',
        'email',
        'phone',
        'address',
        'correspondence_address',
        'comment',
        'cms_content',
        'is_visible',
        'legal_guardian_name',
        'legal_guardian_phone',
        'legal_guardian_name2',
        'legal_guardian_phone2',
        'accountant_number',
        'diagnosis_of_the_disease'
    ];

    protected static $logAttributes = ['*'];

    /**
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_visible' => 'boolean',
    ];

    public static $fields = [
        'birth_date' => 'Data urodzenia',
        'join_date' => 'Data dołączenia',
        'contract_expiration_date' => 'Data zakończenia umowy',
        'email' => 'E-mail',
        'phone' => 'Telefon',
        'address' => 'Adres',
        'correspondence_address' => 'Adres korespondencyjny',
        'comment' => 'Uwagi',
        'legal_guardian_name' => 'Imię i nazwisko opiekuna 1',
        'legal_guardian_phone' => 'Telefon opiekuna 1',
        'legal_guardian_name2' => 'Imię i nazwisko opiekuna 2',
        'legal_guardian_phone2' => 'Telefon opiekuna 2',
        'accountant_number' => 'Numer księgowy',
        'diagnosis_of_the_disease' => 'Rozpoznanie choroby'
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
     * @param $query
     * @return mixed
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', 1);
    }

    public function user()
    {
        return $this->hasOne('App\User', 'kid_id', 'id');
    }

    public function getValidCertificateAttribute()
    {
        return \Modules\CRM\Entities\KidsCertificates::where('kid_id', $this->id)->whereDate('end_date', '>=', \Carbon\Carbon::now()->toDateString())->first();
    }

    public function getHasAcceptedRegulationsAttribute(){
        return $this->regulations_accept_date;
    }

    public function getHasAcceptedStatementAttribute(){
        return $this->statement_date;
    }

    public function certificates()
    {
        return $this->hasMany('Modules\CRM\Entities\KidsCertificates', 'kid_id', 'id');
    }

    public function documents()
    {
        return $this->hasMany('Modules\CRM\Entities\KidsDocuments', 'kid_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany('Modules\CRM\Entities\Transactions', 'kid_id', 'id')->orderBy('data_operacji', 'DESC');
    }

    public function getHasElearningGrantsAttribute(){
        return ($this->elearning_grants()->where('content_tree_id',Tree::ELEARNING_NODE)->first());
    }

    public function elearning_grants()
    {
        return $this->belongsToMany('Modules\Content\Entities\Tree', 'elearning_kids', 'kid_id', 'content_tree_id');
    }

    public function getBalanceAttribute()
    {
        $balance = 0;
        foreach ($this->transactions as $item) {
            if ($item->wplata > 0) {
                $balance += $item->wplata;
            }
            if ($item->wyplata > 0) {
                $balance -= $item->wyplata;
            }
            $balance = round($balance, 2);
        }
        return number_format($balance, 2, '.', '');
    }


}
