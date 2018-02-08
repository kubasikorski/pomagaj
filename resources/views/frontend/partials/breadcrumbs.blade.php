<ol class="breadcrumb">
    <li><a href="{{ url($lang) }}">@gt('Strona główna')</a></li>
    @foreach($breadcrumbs as $crumb)
        <li><a href="{{ url($crumb->url->url) }}">{{ $crumb->title }}</a></li>
    @endforeach
</ol>