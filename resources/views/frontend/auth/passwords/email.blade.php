@extends('frontend.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xs-10 col-xs-offset-1 col-sm-6 col-sm-offset-3 col-md-4 col-md-offset-4">
            <h1>@lang('auth.reset_password_title')</h1>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('frontend.password.email', $lang) }}">
                {{ csrf_field() }}

                <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required placeholder="@lang('auth.email')">
                    @if ($errors->has('email'))
                        <div class="help-block">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">@lang('auth.reset_password_send')</button>
            </form>
        </div>
    </div>
@endsection
