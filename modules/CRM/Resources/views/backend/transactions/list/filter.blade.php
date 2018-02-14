<form action="{{ route('backend.crm.transactions.list.filter') }}" method="post">
    {{ csrf_field() }}
    {{ method_field('post') }}

    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Wyszukiwanie')</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_kid_id">@gt('Dziecko')</label>
                        <select name="filter[kid_id]" id="filter_order_id"
                               class="form-control select2">
                            <option value=""> - wybierz dziecko - </option>
                        @foreach($kids as $kid)
                                <option @if( isset($filter['kid_id']) && $filter['kid_id'] == $kid->id)selected @endif value="{{$kid->id}}"> {{$kid->surname}} {{$kid->name}}</option>
                            @endforeach
                        </select>

                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_data_operacji_od">@gt('Data od')</label>
                        <input type="text" name="filter[data_operacji_od]" value="{{ $filter['data_operacji_od'] or '' }}" id="filter_data_operacji_od"
                               class="form-control datepicker">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_data_operacji_do">@gt('Data do')</label>
                        <input type="text" name="filter[data_operacji_do]" value="{{ $filter['data_operacji_do'] or '' }}" id="filter_data_operacji_do"
                               class="form-control datepicker">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_kontrahent">@gt('Kontrahent')</label>
                        <input type="text" name="filter[kontrahent]" value="{{ $filter['kontrahent'] or '' }}" id="filter_kontrahent"
                               class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_tytulem">@gt('Tytuł')</label>
                        <input type="text" name="filter[tytulem]" value="{{ $filter['tytulem'] or '' }}" id="filter_tytulem"
                               class="form-control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_wplata_od">@gt('Wpłata od')</label>
                        <input type="number" step="0.01" name="filter[wplata_od]" value="{{ $filter['wplata_od'] or '' }}" id="filter_wplata_od"
                               class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_wplata_do">@gt('Wpłata do')</label>
                        <input type="number" step="0.01" name="filter[wplata_do]" value="{{ $filter['wplata_do'] or '' }}" id="filter_wplata_do"
                               class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_wyplata_od">@gt('Wypłata od')</label>
                        <input type="number" step="0.01" name="filter[wyplata_od]" value="{{ $filter['wyplata_od'] or '' }}" id="filter_wyplata_od"
                               class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_wyplata_do">@gt('Wypłata do')</label>
                        <input type="number" step="0.01" name="filter[wyplata_do]" value="{{ $filter['wyplata_do'] or '' }}" id="filter_wyplata_do"
                               class="form-control">
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-footer">
            <a href="{{ route('backend.crm.transactions.list.filter') }}" class="btn btn-default pull-left">@gt('Resetuj')</a>
            <button type="submit" class="btn btn-primary">@gt('Filtruj')</button>
        </div>
    </div>
</form>