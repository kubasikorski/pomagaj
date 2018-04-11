@foreach($cnt->render as $item)
    <h3>{{$item->list_title}}</h3>
    @if($item->file)
        <img class="img-responsive" src="{{$item->file->web_dir}}/{{$item->file->file_name}}">
    @endif
@endforeach