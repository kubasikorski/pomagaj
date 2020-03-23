@foreach($documents as $cnt)
<div class="content-item">
    <h3>{{$cnt->title}}</h3>
    @if($cnt->files->isNotEmpty())
        <ul class="downloads">
            @foreach($cnt->files as $file)
                <li>
                    <a href="{{ $file->download }}"><i
                                class="fa fa-download"></i> {{ $file->pivot->title!='' ? $file->pivot->title : $file->file_name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endforeach