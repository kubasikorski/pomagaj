@extends('backend.layouts.auth')

@section('bodyclass', 'auth')

@section('content')
    <h1>@lang('auth.reset_password_title')</h1>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('backend.password.reset') }}" class="panel">
        {{ csrf_field() }}
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group{{ $errors->has('username') ? ' has-error' : '' }}">
            <label for="username">@lang('auth.username')</label>
            <input id="username" type="text" class="form-control" name="username" value="{{ $username or old('username') }}" required placeholder="@lang('auth.username')" v-focus>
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

        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
            <label for="password_confirmation">@lang('auth.password_repeat')</label>
            <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required placeholder="@lang('auth.password_repeat')">
            @if ($errors->has('password_confirmation'))
                <div class="help-block">{{ $errors->first('password_confirmation') }}</div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">@lang('auth.reset_password')</button>
    </form>
@endsection
