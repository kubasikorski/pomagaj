@if($cnt->files->isNotEmpty())
    <div class="row">
        @foreach($cnt->files as $photo)
            <div class="col-xs-{{ $cnt->params['col_xs'] }} col-sm-{{ $cnt->params['col_sm'] }} col-md-{{ $cnt->params['col_md'] }} col-lg-{{ $cnt->params['col_lg'] }}">
                <div class="thumbnail">
                    <a data-lightbox="gallery_{{$cnt->id}}" title="{{ $photo->pivot->title }}" href="{{ route('imagecache', ['optimize', $photo->file_name]) }}">
                        <img src="{{ route('imagecache', ['content_gallery', $photo->file_name]) }}" alt="{{ $photo->pivot->title }}" title="{{ $photo->pivot->title }}" class="img-fluid">
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif