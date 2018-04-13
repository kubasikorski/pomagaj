<div class="row">
    @foreach($cnt->render as $item)
        <div class="col-xs-12 col-md-4">
            <div class="listitem">

                <div class="picture"><a href="{{ url($item->url->url) }}">
                        @if($item->file)
                        <img src="{{ route('imagecache', ['side_thumb', $item->file->file_name]) }}" alt="" class="img-fluid"></a>
                        @endif
                </div>
                <div class="title"><a href="{{ url($item->url->url) }}">{{$item->list_title}}</a><br>{!! $item->badge($item->group_id) !!}</div>
                <div class="lead"><a href="{{ url($item->url->url) }}">Więcej »</a></div>
            </div>
        </div>
    @endforeach
</div>