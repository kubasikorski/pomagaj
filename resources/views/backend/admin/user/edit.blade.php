@extends('backend.layouts.app')

@section('title', gt('Użytkownicy'))

@section('buttons')
    @grant('backend-user-index')
    <a href="{{ route('backend.admin.user.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
    @endgrant
    @grant('backend-user-create')
    <a href="{{ route('backend.admin.user.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj
        wpis')</a>
    @endgrant
@endsection

@section('content')
    <form action="{{ route('backend.admin.user.update', $model->id) }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}

        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Edycja')</h3>
            </div>
            <div class="panel-body">

                @include('backend.admin.user._form')

            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
            </div>
        </div>
    </form>

    <form action="{{ route('backend.admin.user.password', $model->id) }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}

        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Zmiana hasła')</h3>
            </div>
            <div class="panel-body">

                @include('backend.admin.user._password')

            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
            </div>
        </div>
    </form>

    <div class="row">
        <div class="col-md-6">
            <form action="{{ route('backend.admin.user.grants', $model->id) }}" method="post">
                {{ csrf_field() }}
                {{ method_field('put') }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Uprawnienia')</h3>
                    </div>
                    <div class="panel-body">

                        <ul class="list-unstyled">
                            @foreach($grants as $grant_module)
                                <li>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox"
                                                   class="toggle-check"
                                                   data-check="module-{{ $grant_module->id }}"
                                                   name="grant[]"
                                                   value="{{ $grant_module->id }}"
                                                    {{ in_array($grant_module->id, $model_grants) ? 'checked' : '' }}
                                                    {{ $model->id == \Auth::id() ? ' disabled' : '' }}>
                                            <strong>@gt($grant_module->name)</strong>
                                        </label>
                                    </div>
                                    <ul class="list-unstyled list-unstyled-padded">
                                        @foreach($grant_module->models as $grant_model)
                                            <li>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox"
                                                               class="no-uniform toggle-check parent-check module-{{ $grant_module->id }}"
                                                               data-check="model-{{ $grant_model->id }}"
                                                               data-parent="module-{{ $grant_module->id }}"
                                                               name="grant[]"
                                                               value="{{ $grant_model->id }}"
                                                                {{ in_array($grant_model->id, $model_grants) ? 'checked' : '' }}
                                                                {{ $model->id == \Auth::id() ? ' disabled' : '' }}>
                                                        @gt($grant_model->name)
                                                    </label>
                                                </div>
                                                <ul class="list-unstyled list-unstyled-padded">
                                                    @foreach($grant_model->grants as $grant)
                                                        <li>
                                                            <div class="checkbox">
                                                                <label>
                                                                    <input type="checkbox"
                                                                           class="no-uniform parent-check module-{{ $grant_module->id }} model-{{ $grant_model->id }}"
                                                                           data-parent="model-{{ $grant_model->id }}"
                                                                           name="grant[]"
                                                                           value="{{ $grant->id }}"
                                                                            {{ in_array($grant->id, $model_grants) ? 'checked' : '' }}
                                                                            {{ $model->id == \Auth::id() ? ' disabled' : '' }}>
                                                                    @gt($grant->name)
                                                                </label>
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @if ($model->id != \Auth::id())
                        <div class="panel-footer">
                            <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
                        </div>
                    @endif
                </div>
            </form>
        </div>
        <div class="col-md-6">
            <form action="{{ route('backend.admin.user.domainlocale', $model->id) }}" method="post">
                {{ csrf_field() }}
                {{ method_field('put') }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Domeny i języki')</h3>
                    </div>
                    <div class="panel-body">
                        <ul class="list-unstyled">
                            @foreach($domains as $domain)
                                <li>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox"
                                                   class="no-uniform toggle-check"
                                                   data-check="domain-{{ $domain->id }}"
                                                    {{ array_key_exists($domain->id, $model_locales) ? 'checked' : '' }}
                                                    {{ $model->id == \Auth::id() ? ' disabled' : '' }}>
                                            <strong>{{ $domain->name }}</strong>
                                        </label>
                                    </div>
                                    <ul class="list-unstyled list-unstyled-padded">
                                        @foreach($domain->locales as $locale)
                                            <li>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox"
                                                               class="no-uniform parent-check domain-{{ $domain->id }}"
                                                               data-parent="domain-{{ $domain->id }}"
                                                               name="locale[{{ $domain->id }}][]"
                                                               value="{{ $locale->id }}"
                                                                {{ array_key_exists($domain->id, $model_locales) && in_array($locale->id, $model_locales[$domain->id]) ? 'checked' : '' }}
                                                                {{ $model->id == \Auth::id() ? ' disabled' : '' }}>
                                                        {{ $locale->name }} ({{ $locale->code }})
                                                    </label>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @if ($model->id != \Auth::id())
                        <div class="panel-footer">
                            <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript">
        $(function () {
            $('.datepicker').datetimepicker({
                locale: 'pl',
                format: 'YYYY-MM-DD'
            });
        });
    </script>
@endsection