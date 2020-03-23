@grant('module-crm')
    @grant('crm-kids')
    <li class="sidebar-dropdown{!! is_active_url('crm/kids', ' active open') !!}">
        <a class="sidebar-dropdown-toggle waves-effect" href="#">
            <i class="fa fa-fw fa-user"></i>
            <span>@gt('Dzieci') <i class="arrow fa fa-angle-left"></i></span>
        </a>
        <ul class="sidebar-dropdown-menu">
            @grant('crm-kids-index')
            <li{!! is_active_url('crm/kids') !!}><a href="{{ route('backend.crm.kids.index') }}">@gt('Zarządzanie dziećmi')</a></li>
            @grant('crm-kids-export')
            <li{!! is_active_url('crm/kids/export') !!}><a href="{{ route('backend.crm.kids.export.index') }}">@gt('Eksport danych dzieci')</a></li>
            @endgrant
            @endgrant
        </ul>
    </li>
    @endgrant
    @grant('crm-transactions')
    <li class="sidebar-dropdown{!! is_active_url('crm/transactions', ' active open') !!}">
        <a class="sidebar-dropdown-toggle waves-effect" href="#">
            <i class="fa fa-fw fa-money"></i>
            <span>@gt('Transakcje') <i class="arrow fa fa-angle-left"></i></span>
        </a>
        <ul class="sidebar-dropdown-menu">
            @grant('crm-transactions-import')
            <li{!! is_active_url('crm/transactions/import') !!}><a href="{{ route('backend.crm.transactions.import.index') }}">@gt('Importuj transakcje')</a></li>
            @endgrant
            @grant('crm-transactions-list')
            <li{!! is_active_url('crm/transactions/list') !!}><a href="{{ route('backend.crm.transactions.list.index') }}">@gt('Lista transakcji')</a></li>
            @endgrant
        </ul>
    </li>
    @endgrant
    @grant('crm-reports')
    <li class="sidebar-dropdown{!! is_active_url('crm/reports', ' active open') !!}">
        <a class="sidebar-dropdown-toggle waves-effect" href="#">
            <i class="fa fa-fw fa-bar-chart"></i>
            <span>@gt('Raporty') <i class="arrow fa fa-angle-left"></i></span>
        </a>
        <ul class="sidebar-dropdown-menu">
            @grant('crm-reports-kidsbalance')
            <li{!! is_active_url('crm/reports/kids-balance') !!}><a href="{{ route('backend.crm.reports.kids-balance.index') }}">@gt('Salda dzieci')</a></li>
            @endgrant
            @grant('crm-reports-disability')
            <li{!! is_active_url('crm/reports/disability') !!}><a href="{{ route('backend.crm.reports.disability.index') }}">@gt('Orzeczenia o niepełnosprawności')</a></li>
            @endgrant
            @grant('crm-reports-kidsbalance')
            <li{!! is_active_url('crm/reports/rodo-acceptance') !!}><a href="{{ route('backend.crm.reports.rodo-acceptance.index') }}">@gt('Akceptacje RODO')</a></li>
            <li{!! is_active_url('crm/reports/regulations-acceptance') !!}><a href="{{ route('backend.crm.reports.regulations-acceptance.index') }}">@gt('Akceptacje regulaminu')</a></li>
            @endgrant
            @grant('crm-reports-kids-log')
            <li{!! is_active_url('crm/reports/kids-log') !!}><a href="{{ route('backend.crm.reports.kids-log.index') }}">@gt('Historia zmian')</a></li>
            @endgrant
        </ul>
    </li>
    @endgrant
@endgrant