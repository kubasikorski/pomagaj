<div class="collapse navbar-collapse" id="mainnav">
    <ul class="navbar-nav mr-auto">
        @foreach($content_nav as $key=> $node)
            @if ($node->children->isNotEmpty())
                <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" id="navbarDropdown" href="#"
                                                 role="button" data-toggle="dropdown">{{ $node->title }}</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        @foreach($node->children as $child)
                            <a class="dropdown-item" href="{{ url($child->url->url) }}">{{ $child->title }}</a>
                        @endforeach
                    </div>
                </li>
            @else
                <li class="nav-item @if($key==6) last @endif">
                    <a class="nav-link" href="{{ url($node->url->url) }}">{{ $node->title }}</a>
                </li>
            @endif
        @endforeach
        {{--<li class="nav-item login"><a class="nav-link" href="{{ route('frontend.login', $lang) }}">Logowanie</a></li>--}}
        <li class="nav-item login"><a class="nav-link" target="_blank" href="https://www.facebook.com/FundacjaDzieciomPomagaj/"><i class="fa fa-facebook-f"></i></a></li>
    </ul>
</div>