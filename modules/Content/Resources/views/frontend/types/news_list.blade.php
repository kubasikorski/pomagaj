@foreach($cnt->render as $list)
    @if($list->group->slug == 'zamowienia-publiczne')
        <div class="listitem">
            <div class="title">{{$list->title}}</div>
            <div class="details"><span class="date">{{$list->human_date}}</span></div>
            <div class="lead">{!! ($list->content) !!}</div>
        </div>
        <hr>
    @else
        <div class="listitem">
            <div class="title">
                @if($list->read_more_url!='')
                    <a href="{{$list->read_more_url}}">{{$list->title}}</a>
                @elseif($list->content!='')
                    <a class="news_read_more" data-newsid="{{$list->id}}" href="#">{{$list->title}}</a>
                @else
                    {{$list->title}}
                @endif
            </div>
            <div class="details"><span class="date">{{$list->human_date}}</span>{!! $list->badge !!}
            </div>
            <div class="lead">{!! nl2br($list->short_content) !!} @if($list->read_more_url!='')<a
                        href="{{$list->read_more_url}}">Więcej
                    »</a>@elseif($list->content!='') <a class="news_read_more" data-newsid="{{$list->id}}" href="#">Więcej
                    »</a> @endif</div>
            <div id="news_content_{{$list->id}}" class="news_content">{!! $list->content !!}</div>
        </div>
        <hr>
    @endif
@endforeach
{{$cnt->render->appends(['g' => Request::input('g')])->links('vendor.pagination.bootstrap-4')}}