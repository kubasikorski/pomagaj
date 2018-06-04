@if(isset($sidebar['newsList']) && count($sidebar['newsList'])>0)
    <div id="newslist">
        <div class="heading">
            <h2>Aktualności<a href="/pl/aktualnosci"><i class="fa fa-list"></i></a></h2>
        </div>
        <div class="row">
            <div class="col">
                @foreach($sidebar['newsList'] as $item)
                    <div class="listitem">
                        <div class="picture">
                            @if(isset($item->file))
                                <a {!! $item->readmorehome !!}><img class="img-fluid"
                                                 src="{{ route('imagecache', ['side_thumb', $item->file->file_name]) }}"
                                                 alt=""/></a>
                            @else
                                <a {!! $item->readmorehome !!}><img class="img-fluid"
                                                 src="{{$item->badgeThumb}}" alt=""/></a>
                            @endif
                        </div>
                        <div class="title"><a {!! $item->readmorehome !!}>{{$item->title}}</a></div>
                        <div class="details"><span class="date">{{$item->humanDate}}</span>{!! $item->badge !!}
                        </div>
                        <div class="lead">{{$item->short_content}} <a {!! $item->readmorehome !!}>Więcej &raquo;</a></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif