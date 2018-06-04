{{--glowna--}}
@if($cnt->node->is_home == true)
    {{--lewo--}}
    @if($cnt->space == 'left')
        @if(isset($cnt->files[0]))
            <div id="slider">
                <div class="slide-fader">
                    @foreach($cnt->files as $slide)
                        <div class="slide container"
                             style="background-image:url({{ route('imagecache', ['home_slider',$slide->file_name]) }})">
                            <div class="over row"><a class="title col-md-auto mr-auto"
                                                     href="{{$slide->pivot->link_url}}">{{ $slide->pivot->title ?: '' }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <span class="navigation col-md-auto">
                    {{--<i--}}
                                {{--class="fa fa-arrow-left prev-arrow"></i> &nbsp; <i--}}
                                {{--class="fa fa-arrow-right next-arrow"></i>--}}
                </span>
            </div>
        @endif
        {{--prawo--}}
    @elseif($cnt->space == 'right')
        <ul id="worthseeing">
            @if($cnt->files->isNotEmpty())
                @foreach($cnt->files as $key=>$file)
                    <li style="background-size: cover;background-image:url({{ route('imagecache', ['home_slider',$file->file_name]) }})" class="bg-col-{{$key+1}}"><a
                                href="{{$file->pivot->link_url}}">{{ $file->pivot->title ?: '' }}</a></li>
                @endforeach
            @endif
        </ul>
    @endif
@else
@endif