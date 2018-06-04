<ul id="breadcrumbtitle">
    <li class="bread"><a href="/">@gt('Strona główna')</a></li>
    @foreach($breadcrumbs as $crumb)
        <li class="bread"><a href="{{ url($crumb->url->url) }}">{{ $crumb->title }}</a></li>
    @endforeach
    <li class="crumb"><h1>@if($crumb->title){{$crumb->title}}@else{{$node->title}}@endif</h1></li>
</ul>