@if($cnt->content)
    <div class="embed-responsive embed-responsive-{{ $cnt->params['proportion'] }}">
        <iframe class="embed-responsive-item" src="//www.youtube.com/embed/{{$cnt->params['video_tag']}}?rel=0" allowfullscreen=""></iframe>
    </div>
@endif