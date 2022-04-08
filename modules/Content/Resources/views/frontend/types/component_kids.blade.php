@foreach($cnt->render as $item)
<div class="content-item"><h3>{{$item->surname}} {{$item->name}}</h3>
    <div class="row">
        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2"><p><img
                        src="{{ route('imagecache', ['kid_template_xs', 'kids-photos/'.$item->id.'/'.$item->photo_file]) }}"
                        alt="agnieszka-nowak-1.jpg" class="img-fluid"><br>{{$item->accountant_number}}</p></div>
        <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">{!! $item->cms_content !!}</div>
    </div>
</div>
@endforeach
<hr>
{{$cnt->render->links('vendor.pagination.bootstrap-4')}}