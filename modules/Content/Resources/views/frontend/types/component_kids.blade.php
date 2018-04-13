<div class="row">
    @foreach($cnt->render as $item)
        <div class="col-xs-12 col-md-4">
            <div class="listitem">
                <div class="picture"><a href="">
                        <img src="{{ route('imagecache', ['side_thumb', 'kids-photos/'.$item->id.'/'.$item->photo_file]) }}"
                             alt="" class="img-fluid"></a>
                </div>
                <div class="title"><a href="">{{$item->name}} {{$item->surname}}</a></div>
                <div class="lead"><a href="">Więcej »</a></div>
            </div>
        </div>
    @endforeach
</div>