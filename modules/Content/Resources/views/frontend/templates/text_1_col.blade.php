@extends('frontend.layouts.app')

@section('content')
    {{--@include('frontend.partials.breadcrumbs')--}}
    {{--@include('content::frontend.content', ['list' => $content->center])--}}
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @if (\Session::has('message'))
                    <div class="alert alert-success">
                        <ul>
                            <li>{!! \Session::get('message') !!}</li>
                        </ul>
                    </div>
                @endif
                @include('frontend.partials.breadcrumbs')
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @include('content::frontend.content', ['list' => $content->center])
            </div>
            <div class="col-lg-3 col-md-12">
                <div class="row">
                    <div class="col-lg-12 col-md-4 col-sm-12">
                        @include('content::frontend.templates.elements.sidemenu')
                    </div>
                    <div class="col-lg-12 col-md-4 col-sm-6 d-none d-sm-flex">
                        @include('content::frontend.templates.elements.sidenews')
                    </div>
                    <div class="col-lg-12 col-md-4 col-sm-6 d-none d-sm-flex">
                        @include('content::frontend.templates.elements.sidegallery')
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection