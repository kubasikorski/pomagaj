@extends('backend.layouts.app')

@section('title', gt('Import pliku transakcji'))

@section('buttons')
    <a href="{{ route('backend.crm.transactions.import.sql') }}" class="btn btn-primary"><i class="fa fa-download"></i>
        @gt('Importuj
        wpisy ze starej bazy')</a>
@endsection

@section('content')

    <div class="panel panel-mms">
        <form action="{{ route('backend.crm.transactions.import.upload') }}" method="post"
              enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('post') }}
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Wybierz plik transakcji')</h3>
            </div>
            <div class="panel-body">
                <div class="form-group{{ $errors->has('import_file') ? ' has-error' : '' }}">
                    <label for="f_import_file">@gt('Wybierz plik .csv')<sup>*</sup> </label>
                    <input required type="file" name="import_file"
                           value="" id="f_import_file" class="mmsfield form-control"/>
                    @if ($errors->has('import_file'))
                        <span class="help-block"><strong>{{ $errors->first('import_file') }}</strong></span>
                    @endif
                </div>
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Wczytaj plik')</button>
            </div>
        </form>
    </div>
    @if(isset($importList) && count($importList)>0)
        <div class="panel panel-mms">

            <div class="panel-heading">
                <h3 class="panel-title">@gt('Lista przesłanych plików')</h3>
            </div>
            <div class="panel-body">
                <table class="table table-responsive table-bordered">
                    <thead>
                    <tr>
                        <th>
                            Nazwa pliku
                        </th>
                        <th>
                            Data przesłania
                        </th>
                        <th>Przetworzony</th>
                        <th>Status potwierdzenia</th>
                        <th>
                            Akcje
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($importList as $item)
                        <tr>
                            <td>
                                {{$item->orig_file_name}}
                            </td>
                            <td>{{$item->import_date}}</td>
                            <td>{{$item->is_processed}}</td>
                            <td>
                                @if($item->is_confirmed)
                                    <span class="label label-success">@gt('Tak')</span>
                                @else
                                    <span class="label label-default">@gt('Nie')</span>
                                @endif
                            </td>
                            <td>@if($item->import_hash !=null)<a class="btn btn-primary"
                                                                 href="{{route('backend.crm.transactions.import.confirm',[$item->storage_file_name])}}">Zobacz
                                    zawartość</a>@endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@section('js')

@endsection
