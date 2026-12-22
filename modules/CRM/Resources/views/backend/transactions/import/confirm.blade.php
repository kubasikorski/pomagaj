@extends('backend.layouts.app')

@section('title', gt('Potwierdź import danych'))

@section('buttons')
    <form action="{{ route('backend.crm.transactions.import.make',[$file]) }}" method="post"
          enctype="multipart/form-data">
        {{ csrf_field() }}
        {{ method_field('post') }}
        @if($model->is_processed == '0')
            <button type="submit" class="btn btn-primary">@gt('Potwierdź import')</button>
            <a href="{{route('backend.crm.transactions.import.remove',[$file])}}" class="confirm btn btn-danger">@gt('Usuń
                plik importu')</a>
        @else
            <button type="submit" class="btn btn-primary">@gt('Wykonaj ponowny import')</button>
            <a href="{{route('backend.crm.transactions.import.revert',[$file])}}" class="confirm btn btn-danger">@gt('Cofnij zaimportowane transakcje')</a>
        @endif

    </form>
@endsection

@section('content')

    @if(isset($transactions) && count($transactions)>0)
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Zaimportowane dane')</h3>
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-responsive">
                    <thead>
                    <tr>
                        <th>Data operacji</th>
                        <th>Podopieczny</th>
                        <th>Dowód księgowy</th>
                        <th>Wpłata</th>
                        <th>Wypłata</th>
                        <th>Tytułem</th>
                        <th>Kontrahent</th>
                        <th>Kategoria</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions as $key=>$item)
                        <tr>
                            <td>{{$item->data_operacji}}</td>
                            <td>@if(isset($item->kid))<a
                                        href="{{ route('backend.crm.kids.show', $item->kid->id) }}">{{$item->kid->name}} {{$item->kid->surname}}</a> @else
                                    ? @endif</td>
                            <td>{{$item->dowod_ksiegowy}}</td>
                            <td>{{$item->wplata}}</td>
                            <td>{{$item->wyplata}}</td>
                            <td>{{$item->tytulem}}</td>
                            <td>{{$item->kontrahent}}</td>
                            <td>{{$item->kategoria}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="panel panel-mms">

        <div class="panel-heading">
            <h3 class="panel-title">@gt('Potwierdź import danych')</h3>
        </div>
        <div class="panel-body">
            @if(!empty($data) && is_array($data[0] ?? null) && count($data[0]) >= 15)
                <table class="table table-bordered table-responsive">
                    @foreach($data as $key => $row)
                        @if(is_array($row) && ($row[0] ?? '') != '')
                            <tr>
                                @for($i = 0; $i < 15; $i++)
                                    <td>{{ $row[$i] ?? '' }}</td>
                                @endfor
                            </tr>
                        @endif
                    @endforeach
                </table>
            @else
                <p>@gt('Nieprawidłowy format danych!')</p>
            @endif
        </div>
    </div>
@endsection

@section('js')

@endsection