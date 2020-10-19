@if(isset($sidemenu))
    <ul class="bg-col-2 asidemenu">
        <li class="title">{{$ancestor->title}}</li>
        @foreach($sidemenu as $child)
            @if($child->is_submenu_visible == true && $child->is_active == true)
                <li class="link">
                    <a class="@if($child->id == $node->id || $child->id == $node->parent->id) active @endif"
                       href="{{ url($child->url->url) }}">{{ $child->title }}</a>
                    @if ($child->descendants)
                        <ul class="asidemenu2">
                            @foreach($child->descendants as $child2)
                                @if($child2->is_submenu_visible == true && $child2->is_active == true)
                                    <li class="link2">
                                        <a class="@if($child2->id == $node->id) active @endif"
                                           href="{{ url($child2->url->url) }}">{{ $child2->title }}</a></li>
                                @endif
                            @endforeach
                        </ul>
                    @endif

                </li>
            @endif
        @endforeach
    </ul>
@endif
