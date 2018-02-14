<div class="form-group{{ $errors->has($fieldname) ? ' has-error' : '' }}">
    <label for="f_{{$fieldname}}">@gt($fieldtitle)@if($required == true)<sup>*</sup> @endif
    @if(isset($additional) && $additional!='')
        <br><small>{{$additional}}</small>
    @endif
    </label>

    @if($fieldtype == 'textarea')
        <textarea class="mmsfield form-control" cols="40" rows="4" id="f_{{$fieldname}}" name="{{$fieldname}}" @if($required == true) required @endif>{{ old($fieldname, $model->$fieldname) }}</textarea>
    @else
    <input @if($required == true) required @endif type="{{$fieldtype}}" name="{{$fieldname}}"
           value="{{ old($fieldname, $model->$fieldname) }}" id="f_{{$fieldname}}" class="mmsfield form-control @if(isset($datepicker) && $datepicker == true)datepicker @endif"/>
    @endif
    @if ($errors->has($fieldname))
        <span class="help-block"><strong>{{ $errors->first($fieldname) }}</strong></span>
    @endif
</div>