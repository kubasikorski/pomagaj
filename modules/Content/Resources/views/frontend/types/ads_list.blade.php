@if($cnt->files->isNotEmpty())
    <ul>
        @foreach($cnt->files as $file)
            <li>
                <a href="{{ $file->download }}">{{ $file->pivot_title ?: $file->file_name }} {{ size($file->size) }}</a>
            </li>
        @endforeach
    </ul>
@endif