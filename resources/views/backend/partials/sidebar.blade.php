<nav id="sidebar" class="with-navbar-default closed">
    <button type="button" class="navbar-button pull-left sidebar-toggle">
        <i class="fa fa-bars"></i>
    </button>

    <ul class="sidebar-menu">
        <li{!! is_active_url('dashboard') !!}>
            <a href="{{ route('backend.dashboard.show') }}">
                <i class="fa fa-fw fa-home"></i>
                <span>@gt('Pulpit')</span>
            </a>
        </li>

        @grant('module-admin')
        <li class="sidebar-dropdown{!! is_active_url('admin', ' active open') !!}">
            <a class="sidebar-dropdown-toggle waves-effect" href="#">
                <i class="fa fa-fw fa-cog"></i>
                <span>@gt('Administracja') <i class="arrow fa fa-angle-left"></i></span>
            </a>
            <ul class="sidebar-dropdown-menu">
                @grant('backend-user-index')
                <li{!! is_active_url('admin/user') !!}><a href="{{ route('backend.admin.user.index') }}">@gt('Użytkownicy')</a></li>
                @endgrant
                @grant('backend-translation-index')
                {{--<li{!! is_active_url('admin/translation') !!}><a href="{{ route('backend.admin.translation.index') }}">@gt('Tłumaczenia')</a></li>--}}
                @endgrant
                @grant('backend-domain-index')
                {{--<li{!! is_active_url('admin/domain') !!}><a href="{{ route('backend.admin.domain.index') }}">@gt('Domeny')</a></li>--}}
                @endgrant
                @grant('backend-locale-index')
                {{--<li{!! is_active_url('admin/locale') !!}><a href="{{ route('backend.admin.locale.index') }}">@gt('Języki')</a></li>--}}
                @endgrant
                @grant('backend-horizon-index')
                {{--<li><a href="{{ url('horizon') }}" target="_blank">@gt('Horizon')</a></li>--}}
                @endgrant
            </ul>
        </li>
        @endgrant
        @include('filemanager::backend.nav')
        @include('content::backend.nav')
        @include('crm::backend.nav')
    </ul>
</nav>