@extends('backend.layouts.app')

@section('title', gt('Tłumaczenia'))

@section('buttons')
    @grant('backend-translation-export')
    <a href="{{ route('backend.admin.translation.export', request()->only(['page', 'letter'])) }}" class="btn btn-success">@gt('Eksportuj')</a>
    @endgrant
    @grant('backend-translation-imort')
    <a href="{{ route('backend.admin.translation.import', request()->only(['page', 'letter'])) }}" class="btn btn-success">@gt('Importuj')</a>
    @endgrant
@endsection

@section('content')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Tłumaczenia')</h3>
        </div>
        <div class="panel-body">

            @if(count($letters) > 0)
                <a href="{{ route('backend.admin.translation.index') }}" class="btn btn-sm btn-default{{ request('letter') == null ? ' active' : '' }}">@gt('Wszystkie')</a>

                <div class="btn-group" role="group">
                    @foreach($letters as $letter)
                        <a href="{{ route('backend.admin.translation.index', ['letter' => $letter]) }}" class="btn btn-sm btn-default{{ request('letter') == $letter ? ' active' : '' }}">{{ $letter }}</a>
                    @endforeach
                </div>
                <hr>
            @endif

            @if($list->total() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th width="col-xs-2">@gt('Fraza')</th>
                            @if (Auth::user()->is_superadmin)
                                <th width="col-xs-2">@gt('Żródło')</th>
                            @endif
                            @if ($is_admin = Auth::user()->is_admin)
                                <th>&nbsp;</th>
                            @endif
                            @foreach ($locales as $locale)
                                <th>{{ $locale }}</th>
                            @endforeach
                            @grant('backend-translation-export')
                            <th class="col-xs-2 text-right">@gt('Akcje')</th>
                            @endgrant
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($list as $key => $translation)
                            <?php $t = isset($translation[$locale]) ? $translation[$locale] : null; ?>
                            <?php $f = array_first($translation); ?>
                            <tr>
                                <td>{{ $f->key }}</td>
                                @if ($is_admin)
                                    <td>{{ $f->backend ? 'backend' : 'frontend' }}</td>
                                @endif
                                @foreach ($locales as $locale)
                                    <?php $t = isset($translation[$locale]) ? $translation[$locale] : null; ?>
                                    <td class="col-xs-2">
                                        <xeditable model="{{ $t ? $t->value : '' }}" url="{{ route('backend.admin.translation.save') }}" id="{{ $f->md5 }}|{{ $f->key }}|{{ $locale }}|{{ $f->backend }}"></xeditable>
                                        {{--<a href="#"
                                           class="editable"
                                           data-name="{{ $f->md5 }}|{{ $f->key }}|{{ $locale }}|{{ $f->backend }}"
                                           data-type="text"
                                           data-pk="1"
                                           data-url="{{ route('backend.admin.translation.save') }}"
                                           data-title="@gt('Uzupełnij tłumaczenie')"
                                        >
                                            {{ $t ? $t->value : '' }}
                                        </a>--}}
                                    </td>
                                @endforeach
                                @grant('backend-translation-export')
                                <td class="text-right">
                                    <a href="{{ route('backend.admin.translation.destroy', ['translation' => $f->md5, 'page' => request('page', 1), 'letter' => request('letter', null)]) }}" class="confirm-delete btn btn-xs btn-danger"><i class="fa fa-fw fa-trash"></i></a>
                                </td>
                                @endgrant
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p>@gt('Lista jest pusta.')</p>
            @endif

        </div>
        <div class="panel-footer">
            {!! $list->appends(['letter' => request('letter', null)])->links() !!}
        </div>
    </div>
@endsection