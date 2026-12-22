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
            <table class="table table-bordered table-responsive">
                @if(isset($item) && count($item) == 15)
                    @foreach($data as $key=>$item)
                        @if($item[0]!='')
                            <tr>
                                <td>{{$item[0]}}</td>
                                <td>{{$item[1]}}</td>
                                <td>{{$item[2]}}</td>
                                <td>{{$item[3]}}</td>
                                <td>{{$item[4]}}</td>
                                <td>{{$item[5]}}</td>
                                <td>{{$item[6]}}</td>
                                <td>{{$item[7]}}</td>
                                <td>{{$item[8]}}</td>
                                <td>{{$item[9]}}</td>
                                <td>{{$item[10]}}</td>
                                <td>{{$item[11]}}</td>
                                <td>{{$item[12]}}</td>
                                <td>{{$item[13]}}</td>
                                <td>{{$item[14]}}</td>
                            </tr>
                        @endif
                    @endforeach
                @else
                    <p>Nieprawidłowy format danych!</p>
                @endif
            </table>
        </div>
    </div>
@endsection

@section('js')

@endsection