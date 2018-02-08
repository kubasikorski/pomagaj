@extends('backend.layouts.auth')

@section('content')
    <h1>@lang('auth.register_title')</h1>

    <form action="{{ route('backend.register') }}" method="post" class="panel">
        {{ csrf_field() }}

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email">@lang('auth.email')</label>
            <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-control" required placeholder="@lang('auth.email')" v-focus>
            @if ($errors->has('email'))
                <div class="help-block">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="form-group{{ $errors->has('username') ? ' has-error' : '' }}">
            <label for="username">@lang('auth.username')</label>
            <input type="text" name="username" value="{{ old('username') }}" id="username" class="form-control" required placeholder="@lang('auth.username')"/>
            @if ($errors->has('username'))
                <div class="help-block">{{ $errors->first('username') }}</div>
            @endif
        </div>

        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password">@lang('auth.password')</label>
            <input type="password" name="password" id="password" class="form-control" required placeholder="@lang('auth.password')"/>
            @if ($errors->has('password'))
                <div class="help-block">{{ $errors->first('password') }}</div>
            @endif
        </div>
        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
            <label for="password_confirmation">@lang('auth.password_repeat')</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="@lang('auth.password_repeat')"/>
            @if ($errors->has('password_confirmation'))
                <div class="help-block">{{ $errors->first('password_confirmation') }}</div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">@lang('auth.register')</button>
    </form>
@endsection
