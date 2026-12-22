@extends('frontend.layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @include('frontend.partials.breadcrumbs')
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                <div class="alert alert-warning" role="alert">
                    <h4>Serwis chwilowo niedostępny</h4>
                    <p>Trwa aktualizacja subkont... spróbuj za chwilę.</p>
                </div>
                <a href="{{ request()->fullUrl() }}" class="btn btn-primary">Odśwież</a>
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
