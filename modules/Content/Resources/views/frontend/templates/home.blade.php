@extends('frontend.layouts.app')

@section('content')
    <div id="sliderspace">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    @include('content::frontend.content', ['list' => $content->left])
                </div>
                <div class="col-lg-3">
                    @include('content::frontend.content', ['list' => $content->right])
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
                                    <a {!! $item->readmorehome !!}><img class="img-fluid"
                                                                src="{{ route('imagecache', ['side_thumb', $item->file->file_name]) }}"
                                                                alt=""/></a>
                                @else
                                    <a {!! $item->readmorehome !!}><img class="img-fluid"
                                                                src="{{$item->badgeThumb}}" alt=""/></a>
                                @endif
                            </div>
                            <div class="title">
                                <a {!! $item->readmorehome !!}>{{$item->title}}</a>
                            </div>
                            <div class="details"><span class="date">{{$item->humanDate}}</span>{!! $item->badge !!}
                            </div>
                            <div class="lead">{{$item->short_content}} <a {!! $item->readmorehome !!}>Więcej »</a></div>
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
                                <div class="title"><a
                                            href="{{url($gallery->node->url->url)}}">{{$gallery->node->title}}</a></div>
                                <div class="details"><span
                                            class="date">{{$gallery->human_date}}</span> {!! $gallery->badge($gallery->params['group_id']) !!}
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>

        $('.slide-fader').slick({
            dots: false,
            arrows: true,
            infinite: true,
            speed: 500,
            fade: true,
            cssEase: 'linear',
            // autoplay: true,
            // autoplaySpeed: 2000,
            prevArrow: $('.prev-arrow'),
            nextArrow: $('.next-arrow')
        });

    </script>

@endsection