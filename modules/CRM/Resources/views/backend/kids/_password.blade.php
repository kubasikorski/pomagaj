<div class="form-group">
    <label for="login">@gt('Login')</label>
    <input disabled type="text" name="login"
           value="{{$model->user->login }}" id="login" class="form-control"/>
</div>
@include('backend.components.formgroup',['fieldtitle'=>'Hasło','fieldname'=>'password','fieldtype'=>'password','required'=>true])
@include('backend.components.formgroup',['fieldtitle'=>'Powtórz hasło','fieldname'=>'password_confirmation','fieldtype'=>'password','required'=>true])