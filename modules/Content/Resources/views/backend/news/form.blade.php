<h3>Grupa</h3>
<div class="form-group{{ $errors->has('group_id') ? ' has-error' : '' }}">
    <select required name="group_id" id="group_id" class="form-control">
        <option value="">- wybierz -</option>
        @foreach($groups as $group)
            <option @if(old('group_id', $model->group_id) == $group->id)selected
                    @endif value="{{$group->id}}">{{$group->title}}</option>
        @endforeach
    </select>
    @if ($errors->has('group_id'))
        <div class="help-block"><strong>{{ $errors->first('group_id') }}</strong></div>
    @endif
</div>
<h3>Dane podstawowe</h3>
@include('backend.components.formgroup',['fieldtitle'=>'Tytuł','fieldname'=>'title','fieldtype'=>'text','required'=>true])
@include('backend.components.formgroup',['fieldtitle'=>'Data','fieldname'=>'date','fieldtype'=>'text','required'=>false,'datepicker'=>true])
<h3>Treść</h3>
<div class="form-group{{ $errors->has('content') ? ' has-error' : '' }}">
    <textarea type="text" name="content" id="content"
              class="form-control wysiwyg">{{ old('content', $model->content) }}</textarea>
    @if ($errors->has('content'))
        <div class="help-block"><strong>{{ $errors->first('content') }}</strong></div>
    @endif
</div>

<div class="form-group">
    <label>@gt('Zdjęcie')</label>
    <file-manager-file name="file_id" :file='@json($model->file)' :images_only="true"></file-manager-file>
</div>

@include('backend.components.formgroup',['fieldtitle'=>'Czytaj więcej','fieldname'=>'read_more_url','fieldtype'=>'text','required'=>false])
<div class="checkbox labeled">
    <label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="content_is_active"
               value="1"{{ old('is_active', $model->is_active) == '1' ? ' checked' : '' }}>
        @gt('Wpis aktywny')
    </label>
    @if ($errors->has('is_active'))
        <div class="help-block"><strong>{{ $errors->first('is_active') }}</strong></div>
    @endif
</div>