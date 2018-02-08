@extends('backend.layouts.app')

@section('title', gt('profil'))

@section('content')
    <form action="{{ route('backend.profile.update') }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}

        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Edycja')</h3>
            </div>
            <div class="panel-body">

                <div class="form-group{{ $errors->has('username') ? ' has-error' : '' }}">
                    <label for="username" class="required">@gt('Nazwa użytkownika')</label>
                    <input type="text" name="username" value="{{ old('username', $model->username) }}" id="username" class="form-control"/>
                    @if ($errors->has('username'))
                        <div class="help-block">{{ $errors->first('username') }}</div>
                    @endif
                </div>

                <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                    <label for="email" class="required">@gt('E-mail')</label>
                    <input type="email" name="email" value="{{ old('email', $model->email) }}" id="email" class="form-control"/>
                    @if ($errors->has('email'))
                        <div class="help-block">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="form-group{{ $errors->has('first_name') ? ' has-error' : '' }}">
                    <label for="first_name">@gt('Imię')</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $model->first_name) }}" id="first_name" class="form-control"/>
                    @if ($errors->has('first_name'))
                        <div class="help-block">{{ $errors->first('first_name') }}</div>
                    @endif
                </div>

                <div class="form-group{{ $errors->has('last_name') ? ' has-error' : '' }}">
                    <label for="last_name">@gt('Nazwisko')</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $model->last_name) }}" id="last_name" class="form-control"/>
                    @if ($errors->has('last_name'))
                        <div class="help-block">{{ $errors->first('last_name') }}</div>
                    @endif
                </div>

            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zpisz')</button>
            </div>
        </div>
    </form>

    <form action="{{ route('backend.profile.password') }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}

        <div class="panel panel-white">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Zmiana hasła')</h3>
            </div>
            <div class="panel-body">

                <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                    <label for="password" class="required">@gt('Hasło')</label>
                    <input type="password" name="password" id="password" class="form-control"/>
                    @if ($errors->has('password'))
                        <div class="help-block">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                    <label for="password_confirmation" class="required">@gt('Powtórz hasło')</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"/>
                    @if ($errors->has('password_confirmation'))
                        <div class="help-block">{{ $errors->first('password_confirmation') }}</div>
                    @endif
                </div>

            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
            </div>
        </div>
    </form>
@endsection