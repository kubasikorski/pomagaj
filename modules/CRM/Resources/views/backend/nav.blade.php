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
        @endgrant
    </ul>
</li>
@endgrant
@grant('crm-transactions')
<li class="sidebar-dropdown{!! is_active_url('crm/transactions', ' active open') !!}">
    <a class="sidebar-dropdown-toggle waves-effect" href="#">
        <i class="fa fa-fw fa-file-excel-o"></i>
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
@endgrant