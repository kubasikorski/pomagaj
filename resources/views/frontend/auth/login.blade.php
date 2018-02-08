@extends('frontend.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xs-10 col-xs-offset-1 col-sm-6 col-sm-offset-3 col-md-4 col-md-offset-4">
            <h1>@lang('auth.login_title')</h1>

            <form method="POST" action="{{ route('frontend.login', $lang) }}">
                {{ csrf_field() }}

                <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" autofocus required placeholder="@lang('auth.email')">
                    @if ($errors->has('email'))
                        <div class="help-block">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                    <input id="password" type="password" class="form-control" name="password" required placeholder="@lang('auth.password')">
                    @if ($errors->has('password'))
                        <div class="help-block">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <div class="form-group">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> @lang('auth.remember_me')
                        </label>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary">@lang('auth.sign_in')</button>
                    </div>
                    <div class="col-md-6 text-right">
                        <a class="btn btn-link" href="{{ route('frontend.password.request', $lang) }}">@lang('auth.reset_password')</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
