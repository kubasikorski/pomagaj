@grant('module-crm')

<li class="sidebar-dropdown{!! is_active_url('kids', ' active open') !!}">
    <a class="sidebar-dropdown-toggle waves-effect" href="#">
        <i class="fa fa-fw fa-user"></i>
        <span>@gt('Dzieci') <i class="arrow fa fa-angle-left"></i></span>
    </a>
    <ul class="sidebar-dropdown-menu">
        @grant('crm-kids-index')
        <li{!! is_active_url('kids/tree') !!}><a href="{{ route('backend.content.tree.index') }}">@gt('Drzewo kategorii')</a></li>
        @endgrant
    </ul>
</li>
@endgrant