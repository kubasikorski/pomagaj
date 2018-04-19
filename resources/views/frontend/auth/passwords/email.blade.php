@extends('frontend.layouts.app')

@section('content')
    {{--@include('frontend.partials.breadcrumbs')--}}
    {{--@include('content::frontend.content', ['list' => $content->center])--}}
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <ul id="breadcrumbtitle">
                    <li class="bread"><a href="/">Home</a></li>
                    <li class="bread"><a href="/pl/cer-tecza">CER Tęcza</a></li>
                    <li class="bread"><a href="/pl/cer-tecza/dla-rodzicow">Dla rodziców</a></li>
                    <li class="bread"><a href="/pl/cer-tecza/dla-rodzicow/logowanie">Logowanie</a>
                    </li>
                    <li class="crumb"><h1>Resetowanie hasła</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('frontend.password.email', $lang) }}">
                    {{ csrf_field() }}

                    <div class="form-group{{ $errors->has('email') ? ' is-invalid' : '' }}">
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}"
                               required placeholder="@lang('auth.email')">
                        @if ($errors->has('email'))
                            <div class="text-danger">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">@lang('auth.reset_password_send')</button>
                </form>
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