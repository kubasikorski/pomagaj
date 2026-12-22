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

@section('css')
    <style>
        .import-columns > [class*="col-"] {
            min-width: 0;
        }
        .import-panel-body {
            padding: 0;
        }
        .import-panel-body > p {
            padding: 15px;
            margin: 0;
        }
        .import-scroll {
            display: block;
            width: 100%;
            max-height: 60vh;
            overflow: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        .import-scroll > table {
            width: auto !important;
            min-width: 100%;
            max-width: none !important;
            white-space: nowrap;
            margin-bottom: 0;
            /* przy border-collapse: collapse ramki sticky nagłówka "odjeżdżają" */
            border-collapse: separate;
            border-spacing: 0;
        }
        .import-scroll thead th {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f5f5f5;
            box-shadow: inset 0 -2px 0 #ddd;
        }
    </style>
@endsection

@section('content')

    {{-- Panel statusu: porównanie liczby wierszy z pliku z liczbą zaimportowanych transakcji --}}
    @php
        if ($model->is_processed == '0') {
            $statusClass = 'info';
            $statusText = gt('Plik nie został jeszcze zaimportowany.');
        } elseif ($importedCount == $expectedCount) {
            $statusClass = 'success';
            $statusText = gt('Liczba zaimportowanych wierszy zgadza się z liczbą wierszy w pliku.');
        } else {
            $statusClass = 'danger';
            $statusText = gt('Liczba zaimportowanych wierszy NIE zgadza się z liczbą wierszy w pliku!');
        }
    @endphp
    <div class="panel panel-{{ $statusClass }}">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Status importu')</h3>
        </div>
        <div class="panel-body">
            <p><strong>{{ $statusText }}</strong></p>
            <p>
                @gt('Wiersze w pliku (do importu)'): <strong>{{ $expectedCount }}</strong>
                &nbsp;|&nbsp;
                @gt('Zaimportowane transakcje'): <strong>{{ $importedCount }}</strong>
                @if($model->is_processed != '0' && $importedCount != $expectedCount)
                    &nbsp;|&nbsp; @gt('Różnica'): <strong>{{ $expectedCount - $importedCount }}</strong>
                @endif
            </p>

            <hr>

            {{-- Ręczna zmiana statusu potwierdzenia przez operatora --}}
            <form action="{{ route('backend.crm.transactions.import.confirmation', [$file]) }}" method="post"
                  class="form-inline">
                {{ csrf_field() }}
                <div class="form-group">
                    <label for="is_confirmed">@gt('Status potwierdzenia'):</label>
                    <select name="is_confirmed" id="is_confirmed" class="form-control">
                        <option value="1" @if($model->is_confirmed) selected @endif>@gt('Potwierdzony')</option>
                        <option value="0" @if(!$model->is_confirmed) selected @endif>@gt('Niepotwierdzony')</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">@gt('Zapisz status')</button>
                <span class="label label-{{ $model->is_confirmed ? 'success' : 'default' }}">
                    @gt('Aktualnie'): {{ $model->is_confirmed ? gt('potwierdzony') : gt('niepotwierdzony') }}
                </span>
            </form>
        </div>
    </div>

    <div class="row import-columns">
        <div class="col-md-6">
            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Potwierdź import danych') ({{ $expectedCount }})</h3>
                </div>
                <div class="panel-body import-panel-body">
                    @if(!empty($data) && is_array($data[0] ?? null) && count($data[0]) >= 15)
                        <div class="import-scroll">
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                @for($i = 0; $i < 15; $i++)
                                    <th>{{ $data[0][$i] ?? '' }}</th>
                                @endfor
                            </tr>
                            </thead>
                            <tbody>
                            @foreach(array_slice($data, 1) as $row)
                                @if(is_array($row) && ($row[0] ?? '') != '')
                                    <tr>
                                        @for($i = 0; $i < 15; $i++)
                                            <td>{{ $row[$i] ?? '' }}</td>
                                        @endfor
                                    </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                        </div>
                    @else
                        <p>@gt('Nieprawidłowy format danych!')</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Zaimportowane dane') ({{ $importedCount }})</h3>
                </div>
                <div class="panel-body import-panel-body">
                    @if($importedCount > 0)
                        <div class="import-scroll">
                        <table class="table table-bordered table-condensed">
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
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->data_operacji }}</td>
                                    <td>@if(isset($transaction->kid))<a
                                                href="{{ route('backend.crm.kids.show', $transaction->kid->id) }}">{{ $transaction->kid->name }} {{ $transaction->kid->surname }}</a>@else
                                            ? @endif</td>
                                    <td>{{ $transaction->dowod_ksiegowy }}</td>
                                    <td>{{ $transaction->wplata }}</td>
                                    <td>{{ $transaction->wyplata }}</td>
                                    <td>{{ $transaction->tytulem }}</td>
                                    <td>{{ $transaction->kontrahent }}</td>
                                    <td>{{ $transaction->kategoria }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        </div>
                    @else
                        <p>@gt('Brak zaimportowanych transakcji.')</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')

@endsection