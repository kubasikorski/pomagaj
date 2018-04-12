@if($cnt->files->isNotEmpty())
    @foreach($cnt->files as $file)
        <div>
            <a href="{{ $file->download }}"><i class="fa fa-download"></i> {{ $file->pivot->title!='' ? $file->pivot->title : $file->file_name }}</a>
        </div>
    @endforeach
@endif