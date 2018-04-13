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
                                                     src="http://via.placeholder.com/640x360" alt=""/></a>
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
            <h2>Galerie<a href=""><span>Więcej? Przejdź do archiwum &nbsp; </span><i class="fa fa-image"></i></a></h2>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="listitem">
                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360"
                                                              alt=""/></a></div>
                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                        <div class="details"><span class="date">11.11.2018</span><span
                                    class="badge tecza">CER Tęcza</span></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="listitem">
                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360"
                                                              alt=""/></a></div>
                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                        <div class="details"><span class="date">11.11.2018</span><span
                                    class="badge tecza">CER Tęcza</span></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="listitem">
                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360"
                                                              alt=""/></a></div>
                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                        <div class="details"><span class="date">11.11.2018</span><span
                                    class="badge tecza">CER Tęcza</span></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="listitem">
                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360"
                                                              alt=""/></a></div>
                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                        <div class="details"><span class="date">11.11.2018</span><span
                                    class="badge tecza">CER Tęcza</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection