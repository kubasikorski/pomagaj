<div class="row">
    <div class="col-xs-12 col-md-6">
        <div class="listitem">
            <dl class="dl-horizontal">
                <dt>Imię i nazwisko</dt>
                <dd>{{$kid->name}} {{$kid->surname}}</dd>
            </dl>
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
        </div>
    </div>
    <div class="col-xs-12 col-md-6">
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
<hr>
<div class="content-item">
    <div class="row">
        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
            @if($kid->photo_file!='')
                <p><img
                            src="{{ route('imagecache', ['kid_template_xs', 'kids-photos/'.$kid->id.'/'.$kid->photo_file]) }}"
                            alt="agnieszka-nowak-1.jpg" class="img-fluid"></p>
            @endif
        </div>
        @if($kid->cms_content!='')
            <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">{!! $kid->cms_content !!}</div>
        @endif
    </div>
</div>
