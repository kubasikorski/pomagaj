<div class="form-group{{ $errors->has('content') ? ' has-error' : '' }}">
    <label for="content">@gt('Treść')</label>
    <textarea type="text" name="content" id="content" class="form-control wysiwyg">{{ old('content', $model->content) }}</textarea>
    @if ($errors->has('content'))
        <div class="help-block"><strong>{{ $errors->first('content') }}</strong></div>
    @endif
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>@gt('Zdjęcie')</label>
            <file-manager-file name="file_id" :file='@json($model->file)' :images_only="true"></file-manager-file>
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group{{ $errors->has('params.position') ? ' has-error' : '' }}">
            <label for="params_position" class="required">@gt('Położenie')</label><br>
            <label class="radio-inline">
                <input type="radio" name="params[position]" value="left"{{ old('params.position', $model->params['position']) == 'left' ? ' checked' : '' }}> @gt('do lewej')
            </label>
            <label class="radio-inline">
                <input type="radio" name="params[position]" value="right"{{ old('params.position', $model->params['position']) == 'right' ? ' checked' : '' }}> @gt('do prawej')
            </label>
            @if ($errors->has('params.position'))
                <div class="help-block"><strong>{{ $errors->first('params.position') }}</strong></div>
            @endif
        </div>

        <div class="form-group">
            <label>@gt('Szerokość') XS <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title="< 768px"></i></label>
            <content-html-photo-slider name="params[col_xs]" value="{{ $old = old('params.col_xs', $model->params['col_xs']) }}" :data='@json($model->form_data['range'])'></content-html-photo-slider>
        </div>

        <br>

        <div class="form-group">
            <label>@gt('Szerokość') SM <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title="768px - 991px"></i></label>
            <content-html-photo-slider name="params[col_sm]" value="{{ $old = old('params.col_sm', $model->params['col_sm']) }}" :data='@json($model->form_data['range'])'></content-html-photo-slider>
        </div>

        <br>

        <div class="form-group">
            <label>@gt('Szerokość') MD <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title="992px - 1199px"></i></label>
            <content-html-photo-slider name="params[col_md]" value="{{ $old = old('params.col_md', $model->params['col_md']) }}" :data='@json($model->form_data['range'])'></content-html-photo-slider>
        </div>

        <br>

        <div class="form-group">
            <label>@gt('Szerokość') LG <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title=">= 1200px"></i></label>
            <content-html-photo-slider name="params[col_lg]" value="{{ $old = old('params.col_lg', $model->params['col_lg']) }}" :data='@json($model->form_data['range'])'></content-html-photo-slider>
        </div>
    </div>
</div>

@include('backend.partials.wysiwyg')