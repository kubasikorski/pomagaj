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

                <form method="POST" action="{{ route('frontend.login', $lang) }}">
                    {{ csrf_field() }}

                    <div class="form-group{{ $errors->has('login') ? ' has-error' : '' }}">
                        <input id="login" type="text" class="form-control" name="login" value="{{ old('login') }}"
                               autofocus required placeholder="@lang('auth.email')">
                        @if ($errors->has('login'))
                            <div class="text-danger">{{ $errors->first('login') }}</div>
                        @endif
                    </div>

                    <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                        <input id="password" type="password" class="form-control" name="password" required
                               placeholder="@lang('auth.password')">
                        @if ($errors->has('password'))
                            <div class="text-danger">{{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <div class="form-group">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox"
                                       name="remember" {{ old('remember') ? 'checked' : '' }}> @lang('auth.remember_me')
                            </label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary">@lang('auth.sign_in')</button>
                        </div>
                        <div class="col-md-6 text-right">
                            <a class="btn btn-link"
                               href="{{ route('frontend.password.request', $lang) }}">@lang('auth.reset_password')</a>
                        </div>
                    </div>
                </form>
                <hr>
                <p>Logowanie do starego serwisu - <a target="_blank" href="http://pomagaj.home.pl/dzieci">kliknij tutaj</a></p>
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