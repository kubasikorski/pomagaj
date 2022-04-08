<h3>Strona internetowa</h3>
<div class="form-group{{ $errors->has('cms_content') ? ' has-error' : '' }}">
    <label for="content">@gt('Treść')</label>
    <textarea type="text" name="cms_content" id="cms_content"
              class="form-control wysiwyg">{{ old('cms_content', $model->cms_content) }}</textarea>
    @if ($errors->has('cms_content'))
        <div class="help-block"><strong>{{ $errors->first('cms_content') }}</strong></div>
    @endif
</div>

@include('backend.partials.wysiwyg')

<div class="checkbox">
    <label for="is_visible">
        <input type="hidden" name="is_visible" value="0">
        <input type="checkbox" name="is_visible" @if($model->is_visible == true)checked @endif value="1"
               id="is_visible"/> @gt('widoczny na stronie')
    </label>
</div>