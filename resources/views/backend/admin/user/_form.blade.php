<div class="form-group{{ $errors->has('first_name') ? ' has-error' : '' }}">
    <label for="first_name">@gt('Imię')</label>
    <input type="text" name="first_name" value="{{ old('first_name', $model->first_name) }}" id="first_name" class="form-control"/>
    @if ($errors->has('first_name'))
        <span class="help-block"><strong>{{ $errors->first('first_name') }}</strong></span>
    @endif
</div>

<div class="form-group{{ $errors->has('last_name') ? ' has-error' : '' }}">
    <label for="last_name">@gt('Nazwisko')</label>
    <input type="text" name="last_name" value="{{ old('last_name', $model->last_name) }}" id="last_name" class="form-control"/>
    @if ($errors->has('last_name'))
        <span class="help-block"><strong>{{ $errors->first('last_name') }}</strong></span>
    @endif
</div>

<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
    <label for="email" class="required">@gt('E-mail')</label>
    <input type="email" name="email" value="{{ old('email', $model->email) }}" id="email" class="form-control"/>
    @if ($errors->has('email'))
        <span class="help-block"><strong>{{ $errors->first('email') }}</strong></span>
    @endif
</div>

<div class="form-group{{ $errors->has('username') ? ' has-error' : '' }}">
    <label for="username" class="required">@gt('Nazwa użytkownika')</label>
    <input type="text" name="username" value="{{ old('username', $model->username) }}" id="username" class="form-control"/>
    @if ($errors->has('username'))
        <span class="help-block"><strong>{{ $errors->first('username') }}</strong></span>
    @endif
</div>