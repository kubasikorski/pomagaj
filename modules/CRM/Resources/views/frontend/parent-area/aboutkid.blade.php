<h3>{{$kid->name}} {{$kid->surname}}</h3>
<dl class="dl-horizontal">
    <dt>Data urodzenia</dt>
    <dd>{{$kid->birth_date}}</dd>
</dl>
<dl class="dl-horizontal">
    <dt>E-mail</dt>
    <dd>{{$kid->email}}</dd>
</dl>
<dl class="dl-horizontal">
    <dt>Telefon</dt>
    <dd>{{$kid->phone}}</dd>
</dl>
<dl class="dl-horizontal">
    <dt>Adres</dt>
    <dd>{{$kid->address}}</dd>
</dl>
<hr>
@if($kid->legal_guardian_name!='')
    <dl class="dl-horizontal">
        <dt>Opiekun prawny</dt>
        <dd>{{$kid->legal_guardian_name}} ({{$kid->legal_guardian_phone}})</dd>
    </dl>
@endif
@if($kid->legal_guardian_name2!='')
    <dl class="dl-horizontal">
        <dt>Opiekun prawny 2</dt>
        <dd>{{$kid->legal_guardian_name2}} ({{$kid->legal_guardian_phone2}})</dd>
    </dl>
@endif