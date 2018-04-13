{{--glowna--}}
@if($cnt->node->is_home == true)
    {{--lewo--}}
    @if($cnt->space == 'left')
        @if(isset($cnt->files[0]))
            <div id="slider" class="slide-fader">
                @foreach($cnt->files as $slide)
                    <div class="slide container"
                         style="background-image:url({{ route('imagecache', ['home_slider',$slide->file_name]) }})">
                        <div class="over row"><a class="title col-md-auto mr-auto"
                                                 href="{{$slide->pivot->link_url}}">{{ $slide->pivot->title ?:$slide->file_name }}</a>
                            {{--<span class="col-md-auto"><a href=""><i--}}
                            {{--class="fa fa-arrow-left"></i></a> &nbsp; <a href=""><i--}}
                            {{--class="fa fa-arrow-right"></i></a></span>--}}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        {{--prawo--}}
    @elseif($cnt->space == 'right')
        <ul id="worthseeing">
            @if($cnt->files->isNotEmpty())
                @foreach($cnt->files as $key=>$file)
                    <li class="bg-col-{{$key+1}}"><a
                                href="{{$file->pivot->link_url}}">{{ $file->pivot->title ?: $file->file_name }}</a></li>
                @endforeach
            @endif
        </ul>
    @endif
@else
@endif

