<form class="push-right form-inline" action="{{ route('frontend.search', $lang) }}" method="post">
    {{ csrf_field() }}
    {{ method_field('post') }}
    <div class="form-group mb-2">
        <input type="text" class="form-control" name="search" value="{{ old('search',$cnt->render['searchvalue']) }}"
               id="search">
    </div>
    <button type="submit" class="btn btn-primary mb-2">@gt('Szukaj')</button>
</form>
<hr>
@foreach($cnt->render['kids'] as $item)
    <div class="content-item"><h3>{{$item->surname}} {{$item->name}} <span
                    style="font-weight: 300;font-size:12px;color:#ccc;">({{$item->accountant_number}})</span></h3>
        <div class="row">
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                @if($item->photo_file)
                <p>
                    <img
                            src="{{ route('imagecache', ['kid_template_xs', 'kids-photos/'.$item->id.'/'.$item->photo_file]) }}"
                            alt="{{$item->surname}} {{$item->name}}" class="img-fluid">
                </p>
                @endif
            </div>
            <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">{!! $item->cms_content !!}</div>
        </div>
    </div>
@endforeach
<hr>
{{$cnt->render['kids']->links('vendor.pagination.bootstrap-4')}}