@extends('frontend.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xs-10 col-xs-offset-1 col-sm-6 col-sm-offset-3 col-md-4 col-md-offset-4">
            <h1>@lang('auth.register_title')</h1>

            <form action="{{ route('frontend.register', $lang) }}" method="post">
                {{ csrf_field() }}

                <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                    <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-control" required autofocus placeholder="@lang('auth.email')">
                    @if ($errors->has('email'))
                        <div class="text-danger">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                    <input type="password" name="password" id="password" class="form-control" required placeholder="@lang('auth.password')"/>
                    @if ($errors->has('password'))
                        <div class="text-danger">{{ $errors->first('password') }}</div>
                    @endif
                </div>
                <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="@lang('auth.password_repeat')"/>
                    @if ($errors->has('password_confirmation'))
                        <div class="text-danger">{{ $errors->first('password_confirmation') }}</div>
                    @endif
                </div>
                <button type="submit" class="btn btn-primary">@lang('auth.register')</button>
            </form>
        </div>
    </div>
@endsection
