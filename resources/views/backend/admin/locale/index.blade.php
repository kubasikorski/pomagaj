@extends('backend.layouts.app')

@section('title', gt('Języki'))

@section('buttons')
    @grant('backend-locale-create')
    <a href="{{ route('backend.admin.locale.create') }}" class="btn btn-success"><i class="fa fa-plus"></i>@gt('Dodaj wpis')</a>
    @endgrant
@endsection

@section('content')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista')</h3>
        </div>
        <div class="panel-body">

            @if($list->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>@gt('Nazwa')</th>
                            <th>@gt('Kod')</th>
                            <th>@gt('Aktywny')</th>
                            <th class="action">@gt('Akcje')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $v)
                            <tr>
                                <th scope="row">{{ $v->id }}</th>
                                <td>{{ $v->name }}</td>
                                <td>{{ $v->code }}</td>
                                <td><i class="fa fa-fw fa-{{ $v->is_active ? 'check' : 'ban' }}"></i></td>
                                <td class="action">
                                    @grant('backend-locale-update')
                                    <a href="{{ route('backend.admin.locale.edit', $v->id) }}" class="btn btn-xs btn-default"><i class="fa fa-fw fa-edit"></i></a>
                                    @endgrant
                                    @grant('backend-locale-delete')
                                    <form method="post" action="{{ route('backend.admin.locale.destroy', $v->id) }}" class="form-delete">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="button" class="confirm-delete btn btn-xs btn-danger"><i class="fa fa-fw fa-trash"></i></button>
                                    </form>
                                    @endgrant
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p>@gt('Lista jest pusta.')</p>
            @endif

        </div>
    </div>
@endsection