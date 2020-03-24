@grant('module-content')

<li class="sidebar-dropdown{!! is_active_url('content', ' active open') !!}">
    <a class="sidebar-dropdown-toggle waves-effect" href="#">
        <i class="fa fa-fw fa-file-text-o"></i>
        <span>@gt('Struktura i treści') <i class="arrow fa fa-angle-left"></i></span>
    </a>
    <ul class="sidebar-dropdown-menu">
        @grant('content-tree-index')
        <li{!! is_active_url('content/tree') !!}><a href="{{ route('backend.content.tree.index') }}">@gt('Drzewo kategorii')</a></li>
        @endgrant
        @grant('content-content-index')
        <li{!! is_active_url('content/content') !!}><a href="{{ route('backend.content.content.index') }}">@gt('Treści')</a></li>
        <li{!! is_active_url('content/option') !!}><a href="{{ route('backend.content.option.index') }}">@gt('Ustawienia')</a></li>
        @endgrant
        @grant('content-content-news')
        <li{!! is_active_url('content/news') !!}><a href="{{ route('backend.content.news.index') }}">@gt('Aktualności')</a></li>
        @endgrant
    </ul>
</li>
@endgrant