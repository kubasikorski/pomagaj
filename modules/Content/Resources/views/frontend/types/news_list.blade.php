@foreach($cnt->render as $list)
    <div class="listitem">
        <div class="title">
            @if($list->read_more_url!='')
                <a href="{{$list->read_more_url}}">{{$list->title}}</a>
            @else
                {{$list->title}}
            @endif
        </div>
        <div class="details"><span class="date">{{$list->human_date}}</span>{!! $list->badge !!}
        </div>
        <div class="lead">{{$list->short_content}} @if($list->read_more_url!='')<a href="{{$list->read_more_url}}">Więcej
                »</a>@endif</div>
    </div>
    <hr>
@endforeach
{{$cnt->render->links('vendor.pagination.bootstrap-4')}}