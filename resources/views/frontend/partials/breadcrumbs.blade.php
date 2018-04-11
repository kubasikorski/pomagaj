<ul id="breadcrumbtitle">
    @foreach($breadcrumbs as $crumb)
        <li class="bread"><a href="{{ url($crumb->url->url) }}">{{ $crumb->title }}</a></li>
    @endforeach
</ul>