@extends('frontend.layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <ul id="breadcrumbtitle">
                    <li class="bread"><a href="/">@gt('Strona główna')</a></li>
                    <li class="bread"><a href="{{ route('frontend.parent-area.index', $lang) }}">Strefa rodziców</a>
                    </li>
                    <li class="bread"><a
                                href="{{ route('frontend.parent-area.index', $lang) }}">{{$kid->name}} {{$kid->surname}}</a>
                    </li>
                    <li class="crumb"><h1>Oświadczenie o zapoznaniu się z treścią</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @include('crm::frontend.parent-area.new-regulations.statementfile')
                <hr>
                <a href="https://admin.pomagaj.org.pl/file-manager/file/download/66b23177a2" class="btn btn-primary">Pobierz oświadczenie (.pdf)</a> <a target="_blank" href="https://admin.pomagaj.org.pl/uploads/oswiadczenie.pdf"class="btn btn-info">Otwórz plik (.pdf)</a>
                <br><br>
            </div>
            <div class="col-lg-3 col-md-12">
                @include('crm::frontend.parent-area.rightnav',['active'=>'statement'])
            </div>
        </div>
    </div>
@endsection