<div class="form-group{{ $errors->has('group_id') ? ' has-error' : '' }}">
    <label for="group_id">Grupa galerii</label>
    <select name="params[group_id]" id="group_id" class="form-control">
        <option value="">- wybierz -</option>
        @foreach($model->form_data['groups'] as $group)
            <option @if(old('params.group_id', $model->params['group_id']) == $group->id)selected
                    @endif value="{{$group->id}}">{{$group->title}}</option>
        @endforeach
    </select>
    @if ($errors->has('group_id'))
        <div class="help-block"><strong>{{ $errors->first('group_id') }}</strong></div>
    @endif
</div>
<hr>
<file-manager-collection :files='{!! $model->files !!}' :images_only="true" inline-template v-cloak>
    <div>
        <hr v-if="use_files.length > 0">
        <div class="row" v-sortable="{handle: '.handle'}">
            <div class="col-xs-6 col-md-4 col-lg-3" v-for="(file_item, index) in use_files">
                <div class="thumbnail">
                    <input type="hidden" name="file_item[id][]" :value="file_item.id">
                    <img :src="file_item.web_dir + 'thumb_' + file_item.file_name" alt="...">
                </div>
                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-btn">
                            <span class="btn btn-link handle"><i class="fa fa-arrows"></i></span>
                        </div>
                        <input type="text" name="file_item[title][]" :value="file_item.pivot.title" class="form-control" placeholder="@gt('Tytuł')">
                        <div class="input-group-btn">
                            <button type="button" class="btn btn-danger" v-on:click="remove(index)"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-success" v-on:click="showBrowser">@gt('Przeglądaj')</button>
    </div>
</file-manager-collection>

<hr>
<h4>@gt('Ilość w rzędzie')</h4>

<div class="form-group">
    <label>XS <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title="< 768px"></i></label>
    <content-gallery-slider name="params[col_xs]" value="{{ $old = old('params.col_xs', $model->params['col_xs']) }}" :data='@json($model->form_data['range'])'></content-gallery-slider>
</div>

<br>

<div class="form-group">
    <label>SM <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title="768px - 991px"></i></label>
    <content-gallery-slider name="params[col_sm]" value="{{ $old = old('params.col_sm', $model->params['col_sm']) }}" :data='@json($model->form_data['range'])'></content-gallery-slider>
</div>

<br>

<div class="form-group">
    <label>MD <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title="992px - 1199px"></i></label>
    <content-gallery-slider name="params[col_md]" value="{{ $old = old('params.col_md', $model->params['col_md']) }}" :data='@json($model->form_data['range'])'></content-gallery-slider>
</div>

<br>

<div class="form-group">
    <label>LG <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="left" title=">= 1200px"></i></label>
    <content-gallery-slider name="params[col_lg]" value="{{ $old = old('params.col_lg', $model->params['col_lg']) }}" :data='@json($model->form_data['range'])'></content-gallery-slider>
</div>