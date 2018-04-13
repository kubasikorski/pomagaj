@extends('frontend.layouts.app')

@section('content')
    <div id="sliderspace">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div id="slider">
                        <div class="slide container" style="background-image:url(http://via.placeholder.com/1600x900)">
                            <div class="over row"><a class="title col-md-auto mr-auto" href="">Lorem ipsum dolor sit
                                    amet, consectetur adipisicing elit!</a><span class="col-md-auto"><a href=""><i
                                                class="fa fa-arrow-left"></i></a> &nbsp; <a href=""><i
                                                class="fa fa-arrow-right"></i></a></span></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <ul id="worthseeing">
                        <li class="bg-col-1"><a href="#">Lorem ipsum dolor sit amet.</a></li>
                        <li class="bg-col-2"><a href="#">Lorem ipsum dolor sit amet.</a></li>
                        <li class="bg-col-3"><a href="#">Lorem ipsum dolor sit amet.</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div id="newslist">
        <div class="heading container">
            <h2>Aktualności<a href="/pl/aktualnosci"><span>Więcej? Przejdź do archiwum &nbsp; </span><i
                            class="fa fa-list"></i></a>
            </h2>
        </div>
        <div class="container">
            <div class="row">
                @foreach($homecontent['newsList'] as $item)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="listitem">

                            <div class="picture">
                                @if(isset($item->file))
                                    <a href="#"><img class="img-fluid"
                                                     src="{{ route('imagecache', ['side_thumb', $item->file->file_name]) }}"
                                                     alt=""/></a>
                                @else
                                    <a href="#"><img class="img-fluid"
                                                     src="{{$item->badgeThumb}}" alt=""/></a>
                                @endif
                            </div>
                            <div class="title"><a href="#">{{$item->title}}</a></div>
                            <div class="details"><span class="date">{{$item->humanDate}}</span>{!! $item->badge !!}
                            </div>
                            <div class="lead">{{$item->short_content}} <a href="#">Więcej &raquo;</a></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div id="gallerylist">
        <div class="heading container">
            <h2>Galerie<a href="/pl/galerie"><span>Więcej? Przejdź do archiwum &nbsp; </span><i class="fa fa-image"></i></a>
            </h2>
        </div>
        <div class="container">
            <div class="row">
                @foreach($homecontent['galleriesList'] as $gallery)
                    @if(isset($gallery->node->url) && isset($gallery->files[0]))
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="listitem">
                                <div class="picture"><a href="{{url($gallery->node->url->url)}}"><img class="img-fluid"
                                                                      src="{{ route('imagecache', ['content_gallery', $gallery->files[0]->file_name]) }}"
                                                                      alt=""/></a></div>
                                <div class="title"><a href="{{url($gallery->node->url->url)}}">{{$gallery->node->title}}</a></div>
                                <div class="details"><span class="date">{{$gallery->human_date}}</span> {!! $gallery->badge($gallery->params['group_id']) !!}</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

@endsection