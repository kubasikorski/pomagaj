<div class="form-group{{ $errors->has('content') ? ' has-error' : '' }}">
    <label for="content">@gt('URL') (youtube)</label>
    <input type="text" name="content" value="{{ old('content', $model->content) }}" id="content" class="form-control"/>
    @if ($errors->has('content'))
        <div class="help-block">{{ $errors->first('content') }}</div>
    @endif
</div>

<div class="form-group{{ $errors->has('params.proportion') ? ' has-error' : '' }}">
    <label>@gt('Proporcje')</label>
    <div>
        @foreach($model->form_data['proportion'] as $k => $v)
            <label class="radio-inline">
                <input type="radio" name="params[proportion]" value="{{ $k }}"{{ old('params.proportion', $model->params['proportion']) == $k ? ' checked' : '' }}> {{ $v }}
            </label>
        @endforeach
    </div>
    @if ($errors->has('params.proportion'))
        <div class="help-block">{{ $errors->first('params.proportion') }}</div>
    @endif
</div>