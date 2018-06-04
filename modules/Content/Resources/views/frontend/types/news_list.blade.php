@foreach($cnt->render as $list)
    @if($list->group->slug == 'zamowienia-publiczne')
        <div class="listitem">
            <div class="title">{{$list->title}}</div>
            <div class="details"><span class="date">{{$list->human_date}}</span></div>
            <div class="lead">{!! ($list->content) !!}</div>
        </div>
        <hr>
    @else
        <a name="news-{{$list->id}}"></a>
        <div class="col-12 col-sm-12 col-lg-12">
            <div class="listitem row">
                <div class="col-xs-12 col-md-3">
                    <div class="picture">
                        @if(isset($list->file))
                            <a {!! $list->readmore !!}><img class="img-fluid"
                                                            src="{{ route('imagecache', ['side_thumb', $list->file->file_name]) }}"
                                                            alt=""/></a>
                        @else
                            <a {!! $list->readmore !!}><img class="img-fluid"
                                                            src="{{$list->badgeThumb}}" alt=""/></a>
                        @endif
                    </div>
                </div>
                <div class="col-xs-12 col-md-9">
                    <div class="title">
                        <a {!! $list->readmore !!}>{{$list->title}}</a>
                    </div>
                    <div class="details"><span class="date">{{$list->humanDate}}</span>{!! $list->badge !!}
                    </div>
                    @if($newsid==null)
                        <div class="lead">{{$list->short_content}} <a
                                    {!! $list->readmore !!}>Więcej
                                »</a></div>
                    @endif
                </div>
                @if($newsid==null)
                    <div id="news_content_{{$list->id}}" class="news_content">{!! $list->content !!}</div>
                @else
                    <div><br>{{$list->short_content}}<br>{!! $list->content !!}</div>
                @endif
            </div>
        </div>
    @endif
@endforeach
{{$cnt->render->appends(['g' => Request::input('g')])->links('vendor.pagination.bootstrap-4')}}