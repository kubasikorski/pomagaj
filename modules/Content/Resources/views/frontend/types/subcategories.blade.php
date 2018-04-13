{{----}}
{{--<h3>{{$item->list_title}}</h3>--}}
{{--@if($item->file)--}}
{{--<img class="img-responsive" src="{{$item->file->web_dir}}/{{$item->file->file_name}}">--}}
{{--@endif--}}
{{----}}
<div class="row">
    @foreach($cnt->render as $item)
        <div class="col-xs-12 col-md-4">
            <div class="listitem">
                <div class="picture"><a href="{{ url($item->url->url) }}"><img src="{{ route('imagecache', ['side_thumb', $item->file->file_name]) }}" alt="" class="img-fluid"></a>
                </div>
                <div class="title"><a href="{{ url($item->url->url) }}">{{$item->list_title}}</a>{!! $item->badge($item->group_id) !!}</div>
                <div class="lead"><a href="{{ url($item->url->url) }}">Więcej »</a></div>
            </div>
        </div>
    @endforeach
</div>