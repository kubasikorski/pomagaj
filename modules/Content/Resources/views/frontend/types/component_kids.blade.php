@foreach($cnt->render as $item)
    <h3>{{$item->name}} {{$item->surname}}</h3>
    <img src="{{ route('imagecache', ['kid_template_xs', 'kids-photos/'.$item->id.'/'.$item->photo_file]) }}" alt="" class="img-fluid
        float-left float-sm-right float-md-left float-lg-
       right float-xl-left p-5">
    {!! $item->cms_content !!}
@endforeach