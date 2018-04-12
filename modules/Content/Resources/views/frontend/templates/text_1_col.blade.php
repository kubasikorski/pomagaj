@extends('frontend.layouts.app')

@section('content')
    {{--@include('frontend.partials.breadcrumbs')--}}
    {{--@include('content::frontend.content', ['list' => $content->center])--}}
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @include('frontend.partials.breadcrumbs')
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @include('content::frontend.content', ['list' => $content->center])
            </div>
            <div class="col-lg-3 col-md-12">
                <div class="row">
                    <div class="col-lg-12 col-md-4 col-sm-12">
                        @include('content::frontend.templates.sidemenu')
                    </div>
                    <div class="col-lg-12 col-md-4 col-sm-6 d-none d-sm-flex">
                        <div id="newslist">
                            <div class="heading">
                                <h2>Aktualności<a href=""><i class="fa fa-list"></i></a></h2>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="listitem">
                                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                                        <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                                        <div class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nobis dolorum, illum expedita nulla atque et ex saepe porro tenetur, tempore beatae blanditiis neque optio, voluptas consequuntur quo ea rem explicabo. <a href="#">Więcej &raquo;</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-4 col-sm-6 d-none d-sm-flex">
                        <div id="gallerylist">
                            <div class="heading">
                                <h2>Galerie<a href=""><i class="fa fa-image"></i></a></h2>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="listitem">
                                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                                        <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection