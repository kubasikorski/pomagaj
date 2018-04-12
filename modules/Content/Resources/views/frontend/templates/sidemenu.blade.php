<?php $tree = (isset($node->parent->parent) ? $node->parent : $node); ?>
<ul class="bg-col-2 asidemenu">
    @if(isset($tree->parent->children))
        <li class="title">{{$tree->parent->title}}</li>
        @foreach($tree->parent->children as $child)
            <li class="link">
                <a class="@if($child->id == $node->id || $child->id == $node->parent->id) active @endif"
                   href="{{ url($child->url->url) }}">{{ $child->title }}</a>
                @if ($child->children->isNotEmpty())
                    <ul class="asidemenu2">
                        @foreach($child->children as $child2)
                            <li class="link2">
                                <a class="@if($child2->id == $node->id) active @endif"
                                   href="{{ url($child2->url->url) }}">{{ $child2->title }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    @else
        <li class="title">{{$tree->title}}</li>
    @endif
</ul>
