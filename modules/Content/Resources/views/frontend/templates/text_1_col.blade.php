@extends('frontend.layouts.app')

@section('content')
    {{--@include('frontend.partials.breadcrumbs')--}}
    {{--@include('content::frontend.content', ['list' => $content->center])--}}
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @include('frontend.partials.breadcrumbs')
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @if (\Session::has('message'))
                    <div class="alert alert-success">
                        <p>{!! \Session::get('message') !!}</p>
                    </div>
                    <br>
                @endif
                @include('content::frontend.content', ['list' => $content->center])
            </div>
            <div class="col-lg-3 col-md-12">
                <div class="row">
                    @if(isset($content->center) && isset($content->center[0]) && $content->center[0]->type == 'component_kidsx')
                    <div class="col-lg-12 col-md-4 col-sm-12">
                        @include('content::frontend.templates.elements.searchbox')
                    </div>
                    @endif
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