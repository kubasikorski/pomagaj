@foreach($content as $cnt)
    <div class="content-item">
        @if($cnt->title)
            <h3>{{ $cnt->title }}</h3>
        @endif
        @include('content::frontend.types.'.$cnt->type)
    </div>
@endforeach