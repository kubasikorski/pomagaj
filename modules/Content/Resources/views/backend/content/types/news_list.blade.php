<div class="form-group{{ $errors->has('params.group') ? ' has-error' : '' }}">
    <label for="params_group" class="required">@gt('Grupa')</label><br>

    <select class="form-control" name="params[group]">
        <option value="">@gt('Wszystkie')</option>
        @foreach($model->form_data['groups'] as $item)
            <option value="{{$item->id}}"
                    {{ old('params.group', $model->params['group']) == $item->id ? ' selected' : '' }} value="">{{$item->title}}</option>
        @endforeach
    </select>
    @if ($errors->has('params.group'))
        <div class="help-block"><strong>{{ $errors->first('params.group') }}</strong></div>
    @endif
</div>
<div class="form-group{{ $errors->has('params.showlimit') ? ' has-error' : '' }}">
    <label for="params_showlimit" class="required">@gt('Wyświetlaj')</label><br>
    <select class="form-control" name="params[showlimit]">
        <option value="">@gt('Wszystkie')</option>
        <option value="5"
                {{ old('params.showlimit', $model->params['showlimit']) == 5 ? ' selected' : '' }} value="">@gt('5
            ostatnich')</option>
        <option value="10"
                {{ old('params.showlimit', $model->params['showlimit']) == 10 ? ' selected' : '' }} value="">@gt('10
            ostatnich')</option>
        <option value="20"
                {{ old('params.showlimit', $model->params['showlimit']) == 20 ? ' selected' : '' }} value="">@gt('20
            ostatnich')</option>
    </select>
    @if ($errors->has('params.showlimit'))
        <div class="help-block"><strong>{{ $errors->first('params.showlimit') }}</strong></div>
    @endif
</div>
<div class="form-group{{ $errors->has('params.template') ? ' has-error' : '' }}">
    <label for="params_template" class="required">@gt('Wyświetlaj')</label><br>
    <select class="form-control" name="params[template]">
        <option value="full"
                {{ old('params.template', $model->params['template']) == 'full' ? ' selected' : '' }} value="">@gt('Pełen szablon')</option>
        <option value="short"
                {{ old('params.template', $model->params['template']) == 'short' ? ' selected' : '' }} value="">@gt('Skrócony - bez zdjęcia')</option>
        <option value="minimal"
                {{ old('params.template', $model->params['template']) == 'minimal' ? ' selected' : '' }} value="">@gt('Tylko data i tytuł')</option>
    </select>
    @if ($errors->has('params.template'))
        <div class="help-block"><strong>{{ $errors->first('params.template') }}</strong></div>
    @endif
</div>