<div class="form-group{{ $errors->has($fieldname) ? ' has-error' : '' }}">
    <label for="{{$fieldname}}">@gt($fieldtitle)@if($required == true)<sup>*</sup> @endif</label>
    <input @if($required == true) required @endif type="{{$fieldtype}}" name="{{$fieldname}}"
           value="{{ old($fieldname, $model->$fieldname) }}" id="{{$fieldname}}" class="form-control"/>
    @if ($errors->has($fieldname))
        <span class="help-block"><strong>{{ $errors->first($fieldname) }}</strong></span>
    @endif
</div>