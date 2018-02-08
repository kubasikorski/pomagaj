<div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
    <label for="password" class="required">@gt('Hasło')</label>
    <input type="password" name="password" id="password" class="form-control"/>
    @if ($errors->has('password'))
        <span class="help-block"><strong>{{ $errors->first('password') }}</strong></span>
    @endif
</div>

<div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
    <label for="password_confirmation" class="required">@gt('Powtórz hasło')</label>
    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"/>
    @if ($errors->has('password_confirmation'))
        <span class="help-block"><strong>{{ $errors->first('password_confirmation') }}</strong></span>
    @endif
</div>