<div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
    <label for="name" class="required">@gt('Nazwa')</label>
    <input type="text" name="name" value="{{ old('name', $model->name) }}" id="name" class="form-control"/>
    @if ($errors->has('name'))
        <div class="help-block">{{ $errors->first('name') }}</div>
    @endif
</div>

<div class="form-group{{ $errors->has('domain') ? ' has-error' : '' }}">
    <label for="domain" class="required">@gt('Domena')</label>
    <input type="text" name="domain" value="{{ old('domain', $model->domain) }}" id="domain" class="form-control"/>
    @if ($errors->has('domain'))
        <div class="help-block">{{ $errors->first('domain') }}</div>
    @endif
</div>

<div class="form-group{{ $errors->has('subdomains') ? ' has-error' : '' }}">
    <label for="subdomains">@gt('Subdomeny')</label>
    <input type="text" name="subdomains" value="{{ old('subdomains', $model->subdomains) }}" id="subdomains" class="form-control" data-role="tagsinput">
    @if ($errors->has('subdomains'))
        <div class="help-block">{{ $errors->first('subdomains') }}</div>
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

@if (count($locales) > 0)
    <hr>
    <table class="table wa">
        <thead>
        <tr>
            <th>@gt('Język')</th>
            <th>@gt('Aktywna')</th>
            <th>@gt('Widoczna')</th>
        </tr>
        </thead>
        <tbody>
            @foreach($locales as $v)
                <tr>
                    <td>{{ $v->name }}</td>
                    <td><input type="checkbox" name="locale[{{ $v->id }}][is_active]" value="1"{{ $model->locales_by_id->has($v->id) && $model->locales_by_id->get($v->id)->pivot->is_active ? ' checked' : '' }}></td>
                    <td><input type="checkbox" name="locale[{{ $v->id }}][is_visible]" value="1"{{ $model->locales_by_id->has($v->id) && $model->locales_by_id->get($v->id)->pivot->is_visible ? ' checked' : '' }}></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif