<div class="form-group{{ $errors->has('params.group') ? ' has-error' : '' }}">
    <label for="params_group" class="required">@gt('Grupa')</label><br>
    <label class="radio-inline">
        <input type="radio" name="params[group]"
               value=""{{ old('params.group', $model->params['group']) == '' ? ' checked' : '' }}> @gt('Wszystkie')
    </label>
    @foreach($model->form_data['groups'] as $item)
        <label class="radio-inline">
            <input type="radio" name="params[group]"
                   value="{{$item->id}}"{{ old('params.group', $model->params['group']) == $item->id ? ' checked' : '' }}> {{$item->title}}
        </label>
    @endforeach
    @if ($errors->has('params.group'))
        <div class="help-block"><strong>{{ $errors->first('params.group') }}</strong></div>
    @endif
</div>
<div class="form-group{{ $errors->has('params.showlimit') ? ' has-error' : '' }}">
    <label for="params_showlimit" class="required">@gt('Wyświetlaj')</label><br>
    <label class="radio-inline">
        <input type="radio" name="params[showlimit]"
               value=""{{ old('params.showlimit', $model->params['showlimit']) == '' ? ' checked' : '' }}>
        @gt('Wszystkie newsy')
    </label>
    <label class="radio-inline">
        <input type="radio" name="params[showlimit]"
               value="5"{{ old('params.showlimit', $model->params['showlimit']) == 5 ? ' checked' : '' }}> @gt('5
        ostatnich')
    </label>
    <label class="radio-inline">
        <input type="radio" name="params[showlimit]"
               value="5"{{ old('params.showlimit', $model->params['showlimit']) == 10 ? ' checked' : '' }}> @gt('10
        ostatnich')
    </label>
    <label class="radio-inline">
        <input type="radio" name="params[showlimit]"
               value="5"{{ old('params.showlimit', $model->params['showlimit']) == 20 ? ' checked' : '' }}> @gt('20
        ostatnich')
    </label>
    @if ($errors->has('params.showlimit'))
        <div class="help-block"><strong>{{ $errors->first('params.showlimit') }}</strong></div>
    @endif
</div>