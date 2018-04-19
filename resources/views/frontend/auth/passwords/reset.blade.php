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
                    <li class="crumb"><h1>Ustal nowe hasło</h1></li>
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

                    <form method="POST" action="{{ route('frontend.password.reset', $lang) }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <input id="email" type="email" class="form-control" name="email"
                                   value="{{ $email or old('email') }}" required autofocus
                                   placeholder="@lang('auth.email')">
                            @if ($errors->has('email'))
                                <div class="text-danger">{{ $errors->first('email') }}</div>
                            @endif
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <input id="password" type="password" class="form-control" name="password" required
                                   placeholder="@lang('auth.password')">
                            @if ($errors->has('password'))
                                <div class="text-danger">{{ $errors->first('password') }}</div>
                            @endif
                        </div>

                        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                                   required placeholder="@lang('auth.password_repeat')">
                            @if ($errors->has('password_confirmation'))
                                <div class="text-danger">{{ $errors->first('password_confirmation') }}</div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary">@lang('auth.reset_password')</button>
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