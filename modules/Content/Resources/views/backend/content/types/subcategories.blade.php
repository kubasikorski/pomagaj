@foreach($model->form_data['categories'] as $item)
    <div class="row">
        <div class="col-xs-12 col-md-3">
            <h4>{{$item->title}}</h4>
        </div>
        <div class="col-xs-12 col-md-9">
            <div class="form-group">
                <label>@gt('Nazwa podstrony')</label>
                <input type="text" name="list_title[{{$item->id}}]"
                       value="{{$item->list_title}}"
                       class="mmsfield form-control"/>
            </div>
            <div class="form-group">
                <label>@gt('Okładka')</label>
                <file-manager-file name="list_file_id[{{$item->id}}]" :file='@json($item->file)'
                                   :images_only="true"></file-manager-file>
            </div>
        </div>
    </div>
    <hr>
@endforeach
{{-- {{$model->params['file_id'][$item->id]}}--}}