@grant('module-crm')

<li class="sidebar-dropdown{!! is_active_url('crm/kids', ' active open') !!}">
    <a class="sidebar-dropdown-toggle waves-effect" href="#">
        <i class="fa fa-fw fa-user"></i>
        <span>@gt('Dzieci') <i class="arrow fa fa-angle-left"></i></span>
    </a>
    <ul class="sidebar-dropdown-menu">
        @grant('crm-kids-index')
        <li{!! is_active_url('crm/kids') !!}><a href="{{ route('backend.crm.kids.index') }}">@gt('Zarządzanie dziećmi')</a></li>
        @endgrant
    </ul>
</li>
@endgrant