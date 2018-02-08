<div class="form-group{{ $errors->has('content') ? ' has-error' : '' }}">
    <label for="content">@gt('Treść')</label>
    <textarea type="text" name="content" id="content" class="form-control wysiwyg">{{ old('content', $model->content) }}</textarea>
    @if ($errors->has('content'))
        <div class="help-block"><strong>{{ $errors->first('content') }}</strong></div>
    @endif
</div>

@include('backend.partials.wysiwyg')