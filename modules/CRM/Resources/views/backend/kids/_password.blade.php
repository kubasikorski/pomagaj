<div class="form-group">
    <label for="login">@gt('Login')</label>
    <input disabled type="text" name="login"
           value="{{$model->user->login }}" id="login" class="form-control"/>
</div>
<div class="checkbox">
    <label for="is_active">
        <input type="checkbox" name="is_active" @if($model->user->is_active) checked @endif value="1" id="is_active"/> @gt('Konto aktywne')
    </label>
</div>
<hr>
@include('backend.components.formgroup',['fieldtitle'=>'Hasło','fieldname'=>'password','fieldtype'=>'password','required'=>false])
@include('backend.components.formgroup',['fieldtitle'=>'Powtórz hasło','fieldname'=>'password_confirmation','fieldtype'=>'password','required'=>false])
<div class="checkbox">
    <label for="change_password_protection">
        <input type="checkbox" name="change_password_protection" value="1" id="change_password_protection"/> @gt('zaznacz jeśli chcesz zmienić hasło')
    </label>
</div>
<div class="form-group{{ $errors->has('password_expiration_date') ? ' has-error' : '' }}">
    <label for="password_expiration_date" class="required">@gt('Data ważności hasła')</label>
    <input type="text" name="password_expiration_date" value="{{ old('password_expiration_date', $model->user->password_expiration_date) }}" id="password_expiration_date" class="form-control datepicker"/>
    @if ($errors->has('password_expiration_date'))
        <span class="help-block"><strong>{{ $errors->first('password_expiration_date') }}</strong></span>
    @endif
</div>
<div class="form-group">
    <label for="rodo_accept_date">@gt('Data akceptacji RODO')</label>
    <input type="text" disabled name="rodo_accept_date" value="{{ $model->user->rodo_accept_date }}"  class="form-control "/>
</div>
<div class="form-group">
    <label for="rodo_accept_date">@gt('Data akceptacji regulaminu')</label>
    <input type="text" disabled name="regulations_accept_date" value="{{ $model->regulations_accept_date }}"  class="form-control "/>
</div>
<div class="form-group">
    <label for="rodo_accept_date">@gt('Data przesłania oświadczenia')</label>
    <input type="text" name="statement_date" value="{{ $model->statement_date }}"  class="form-control datepicker"/>
</div>