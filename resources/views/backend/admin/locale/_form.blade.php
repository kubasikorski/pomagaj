<div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
    <label for="name" class="required">@gt('Nazwa')</label>
    <input type="text" name="name" value="{{ old('name', $model->name) }}" id="name" class="form-control"/>
    @if ($errors->has('name'))
        <div class="help-block">{{ $errors->first('name') }}</div>
    @endif
</div>

<div class="form-group{{ $errors->has('code') ? ' has-error' : '' }}">
    <label for="code" class="required">@gt('Kod')</label>
    <input type="text" name="code" value="{{ old('code', $model->code) }}" id="code" class="form-control"/>
    @if ($errors->has('code'))
        <div class="help-block"><strong>{{ $errors->first('code') }}</div>
    @endif
</div>

<div class="form-group{{ $errors->has('is_active') ? ' has-error' : '' }}">
    <div class="checkbox">
        <label>
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"{{ old('is_active', $model->is_active) == '1' ? ' checked' : '' }}>
            @gt('Aktywna')
        </label>
    </div>
    @if ($errors->has('is_active'))
        <div class="help-block">{{ $errors->first('is_active') }}</div>
    @endif
</div>
