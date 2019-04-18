@if($cnt->render['type']=='yt')
    @if($cnt->content)
        <div class="embed-responsive embed-responsive-{{ $cnt->params['proportion'] }}">
            <iframe class="embed-responsive-item" src="//www.youtube.com/embed/{{$cnt->params['video_tag']}}?rel=0"
                    allowfullscreen=""></iframe>
        </div>
    @endif
@elseif($cnt->render['type']=='fb')
    <div align="center" class="embed-responsive embed-responsive-16by9">
        <video autoplay controls loop class="embed-responsive-item">
            <source src="{{$cnt->content}}" type="video/mp4">
        </video>
    </div>
@endif