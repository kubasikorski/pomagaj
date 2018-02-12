<h3>Dane podstawowe</h3>
@include('backend.components.formgroup',['fieldtitle'=>'Imię','fieldname'=>'name','fieldtype'=>'text','required'=>true])
@include('backend.components.formgroup',['fieldtitle'=>'Nazwisko','fieldname'=>'surname','fieldtype'=>'text','required'=>true])
@include('backend.components.formgroup',['fieldtitle'=>'Data urodzenia','fieldname'=>'birth_date','fieldtype'=>'text','required'=>false,'datepicker'=>true])
@include('backend.components.formgroup',['fieldtitle'=>'Numer księgowy','fieldname'=>'accountant_number','fieldtype'=>'text','required'=>true])
<h3>Dane teleadresowe</h3>
@include('backend.components.formgroup',['fieldtitle'=>'E-mail','fieldname'=>'email','fieldtype'=>'email','required'=>false])
@include('backend.components.formgroup',['fieldtitle'=>'Telefon','fieldname'=>'phone','fieldtype'=>'text','required'=>false])
@include('backend.components.formgroup',['fieldtitle'=>'Adres','fieldname'=>'address','fieldtype'=>'textarea','required'=>false])
@include('backend.components.formgroup',['fieldtitle'=>'Adres korespondencyjny','fieldname'=>'correspondence_address','fieldtype'=>'textarea','required'=>false])
<h3>Opiekun prawny</h3>
<div class="row">
    <div class="col-xs-12 col-md-6">
        @include('backend.components.formgroup',['fieldtitle'=>'Imię i nazwisko','fieldname'=>'legal_guardian_name','fieldtype'=>'text','required'=>false])
        @include('backend.components.formgroup',['fieldtitle'=>'Telefon','fieldname'=>'legal_guardian_phone','fieldtype'=>'text','required'=>false])
    </div>
    <div class="col-xs-12 col-md-6">
        @include('backend.components.formgroup',['fieldtitle'=>'Imię i nazwisko','fieldname'=>'legal_guardian_name2','fieldtype'=>'text','required'=>false])
        @include('backend.components.formgroup',['fieldtitle'=>'Telefon','fieldname'=>'legal_guardian_phone2','fieldtype'=>'text','required'=>false])
    </div>
</div>
<h3>Pozostałe</h3>
@include('backend.components.formgroup',['fieldtitle'=>'Rozpoznanie choroby','fieldname'=>'diagnosis_of_the_disease','fieldtype'=>'text','required'=>false])
@include('backend.components.formgroup',['fieldtitle'=>'Data podpisania umowy','fieldname'=>'join_date','fieldtype'=>'text','required'=>false,'datepicker'=>true])
@include('backend.components.formgroup',['fieldtitle'=>'Data zakończenia umowy','fieldname'=>'contract_expiration_date','fieldtype'=>'text','required'=>false,'datepicker'=>true])
<hr>
@include('backend.components.formgroup',['fieldtitle'=>'Uwagi','fieldname'=>'comment','fieldtype'=>'textarea','required'=>false])