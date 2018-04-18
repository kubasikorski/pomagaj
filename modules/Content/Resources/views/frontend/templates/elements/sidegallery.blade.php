@if(isset($sidebar['galleriesList']) && count($sidebar['newsList'])>0 && isset($gallery->files[0]))
    <div id="gallerylist">
        <div class="heading">
            <h2>Galerie<a href="/pl/galerie"><i class="fa fa-image"></i></a></h2>
        </div>
        <div class="row">
            <div class="col">
                @foreach($sidebar['galleriesList'] as $gallery)
                    <div class="listitem">
                        <div class="picture"><a href="{{url($gallery->node->url->url)}}"><img class="img-fluid"
                                                                                              src="{{ route('imagecache', ['content_gallery', $gallery->files[0]->file_name]) }}"
                                                                                              alt=""/></a></div>
                        <div class="title"><a href="{{url($gallery->node->url->url)}}">{{$gallery->node->title}}</a>
                        </div>
                        <div class="details"><span
                                    class="date">{{$gallery->human_date}}</span> {!! $gallery->badge($gallery->params['group_id']) !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif