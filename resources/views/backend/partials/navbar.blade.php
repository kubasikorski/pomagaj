<nav class="navbar navbar-default navbar-fixed-top" id="navbar">
    <div class="container-fluid">
        <div class="navbar-header">
            <button class="navbar-button pull-right" type="button" data-toggle="collapse" data-target="#navbar-collapse">
                <i class="fa fa-bars"></i>
            </button>
            <a class="navbar-brand" href="{{ route('backend.dashboard.show') }}">{{ config('app.name') }}</a>
        </div>

        <div class="collapse navbar-collapse" id="navbar-collapse">
            <ul class="nav navbar-nav navbar-right">
                <!-- Domains -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <span class="hidden-sm">@gt('Domena'):</span>
                        {{ session('domain.name') }}
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-list" role="menu">
                        @foreach(session('domains') as $v)
                            <li role="presentation">
                                <a href="{{ route('backend.domain', $v['id']) }}">
                                    {{ $v['name'] }} ({{ $v['domain'] }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <!-- Locales -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <span class="hidden-sm">@gt('Język'):</span>
                        {{ session('locale.name') }}
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-list" role="menu">
                        @foreach(session('locales') as $v)
                            <li role="presentation">
                                <a href="{{ route('backend.locale', $v['id']) }}">
                                    {{ $v['name'] }} ({{ $v['code'] }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-btn fa-user"></i>
                        {{ Auth::user()->name }}
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ route('backend.profile.edit') }}">
                                <i class="fa fa-btn fa-user"></i>
                                @gt('Profil')
                            </a>
                        </li>
                        <li role="separator" class="divider"></li>
                        <li>
                            <a href="{{ route('backend.logout') }}">
                                <i class="fa fa-btn fa-sign-out"></i>
                                @lang('auth.logout')
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>