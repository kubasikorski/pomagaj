@extends('backend.layouts.app')

@section('title', gt('Domeny'))

@section('buttons')
    @grant('backend-domain-create')
    <a href="{{ route('backend.admin.domain.create') }}" class="btn btn-success"><i class="fa fa-plus"></i>@gt('Dodaj wpis')</a>
    @endgrant
@endsection

@section('content')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista domen')</h3>
        </div>
        <div class="panel-body">

            @if(count($list) > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>@gt('Nazwa')</th>
                            <th>@gt('Domena')</th>
                            <th>@gt('Aktywna')</th>
                            <th class="col-xs-2 text-right">@gt('Akcje')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $v)
                            <tr>
                                <th scope="row">{{ $v->id }}</th>
                                <td>{{ $v->name }}</td>
                                <td>{{ $v->domain }}</td>
                                <td><i class="fa fa-fw fa-{{ $v->is_active ? 'check' : 'ban' }}"></i></td>
                                <td class="text-right">
                                    @grant('backend-domain-update')
                                    <a href="{{ route('backend.admin.domain.edit', $v->id) }}" class="btn btn-xs btn-default"><i class="fa fa-fw fa-edit"></i></a>
                                    @endgrant
                                    @grant('backend-domain-delete')
                                    <form method="post" action="{{ route('backend.admin.domain.destroy', $v->id) }}" class="form-delete">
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