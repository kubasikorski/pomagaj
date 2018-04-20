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
                    <li class="crumb"><h1>Informacje o dziecku</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @include('crm::frontend.parent-area.certwarning')
                @include('crm::frontend.parent-area.aboutkid')
            </div>
            <div class="col-lg-3 col-md-12">

                @include('crm::frontend.parent-area.rightnav',['active'=>'index'])
            </div>
        </div>
    </div>
@endsection