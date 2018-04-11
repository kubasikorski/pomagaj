<div id="newslist">
    <div class="heading">
        <h2>{{$kid->name}} {{$kid->surname}}</h2>
    </div>
    <div class="row">
        <div class="col">
            <div class="listitem">
                @if($kid->birth_date)
                    <dl class="dl-horizontal">
                        <dt>Data urodzenia</dt>
                        <dd>{{$kid->birth_date}}</dd>
                    </dl>
                @endif
                @if($kid->email)
                    <dl class="dl-horizontal">
                        <dt>E-mail</dt>
                        <dd>{{$kid->email}}</dd>
                    </dl>
                @endif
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
                        <dd>{{$kid->legal_guardian_name}} @if($kid->legal_guardian_phone)({{$kid->legal_guardian_phone}}
                            )@endif</dd>
                    </dl>
                @endif
                @if($kid->legal_guardian_name2!='')
                    <dl class="dl-horizontal">
                        <dt>Opiekun prawny 2</dt>
                        <dd>{{$kid->legal_guardian_name2}} @if($kid->legal_guardian_phone2)
                                ({{$kid->legal_guardian_phone2}}
                                )@endif</dd>
                    </dl>
                @endif
            </div>
        </div>
    </div>
</div>
