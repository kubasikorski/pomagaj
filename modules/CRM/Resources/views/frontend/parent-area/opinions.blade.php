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
                    <li class="bread"><a
                                href="{{ route('frontend.parent-area.opinions', $lang) }}">Orzeczenia</a>
                    </li>
                    <li class="crumb"><h1>Orzeczenia</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @if($kid->certificates && count($kid->certificates) >0)

                   @include('crm::frontend.parent-area.certwarning')

                    <table class="table table-bordered" style="width:100%">
                        <thead>
                        <tr>
                            <th>Data dodania</th>
                            <th>Początek okresu</th>
                            <th>Koniec okresu</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($kid->certificates as $certificate)
                            <tr>
                                <td>{{$certificate->certificate_date}}</td>
                                <td>{{$certificate->begin_date}}</td>
                                <td>{{$certificate->end_date}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-danger">Brak orzeczeń o niepełnosprawności!</div>

                @endif
            </div>
            <div class="col-lg-3 col-md-12">

                @include('crm::frontend.parent-area.rightnav',['active'=>'opinions'])
            </div>
        </div>
    </div>
@endsection