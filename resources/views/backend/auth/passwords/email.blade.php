@extends('backend.layouts.auth')

@section('bodyclass', 'auth')

@section('content')
    <h1>@lang('auth.reset_password_title')</h1>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('backend.password.email') }}" class="panel">
        {{ csrf_field() }}

        <div class="form-group{{ $errors->has('username') ? ' has-error' : '' }}">
            <label for="username">@lang('auth.username')</label>
            <input type="text" name="username" value="{{ old('username') }}" id="username" class="form-control" required placeholder="@lang('auth.username')" v-focus>
            @if ($errors->has('username'))
                <div class="help-block">{{ $errors->first('username') }}</div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">@lang('auth.reset_password_send')</button>
    </form>
@endsection
