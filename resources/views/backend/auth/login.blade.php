@extends('backend.layouts.auth')

@section('content')
    <h1>@lang('auth.login_title')</h1>

    <form method="POST" action="{{ route('backend.login') }}" class="panel">
        {{ csrf_field() }}

        <div class="form-group{{ $errors->has('username') ? ' has-error' : '' }}">
            <label for="username">@lang('auth.username')</label>
            <input id="username" type="text" class="form-control" name="username" value="{{ old('username') }}" required placeholder="@lang('auth.username')" v-focus>
            @if ($errors->has('username'))
                <div class="help-block">{{ $errors->first('username') }}</div>
            @endif
        </div>

        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password">@lang('auth.password')</label>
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
            <div class="col-sm-6">
                <button type="submit" class="btn btn-primary">@lang('auth.sign_in')</button>
            </div>
            <div class="col-sm-6 text-right">
                <a class="btn btn-link pr0" href="{{ route('backend.password.request') }}">@lang('auth.reset_password')</a>
            </div>
        </div>

        <div class="form-group">

        </div>

        <div class="form-group">

        </div>
    </form>
@endsection
