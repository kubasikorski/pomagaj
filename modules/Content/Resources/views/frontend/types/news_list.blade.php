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
            <a name="news-{{$list->id}}"></a>
            <div class="title">
                <a {!! $list->readmore !!}>{{$list->title}}</a>
            </div>
            <div class="details"><span class="date">{{$list->human_date}}</span>{!! $list->badge !!}
            </div>
            <div class="lead">{!! nl2br($list->short_content) !!} <a
                        {!! $list->readmore !!}>Więcej
                    »</a></div>
            <div id="news_content_{{$list->id}}" class="news_content">{!! $list->content !!}</div>
        </div>
        <hr>
    @endif
@endforeach
{{$cnt->render->appends(['g' => Request::input('g')])->links('vendor.pagination.bootstrap-4')}}