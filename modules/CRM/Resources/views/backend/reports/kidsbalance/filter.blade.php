<form action="{{ route('backend.crm.reports.kids-balance.filter') }}" method="post">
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
            </div>
        </div>
        <div class="panel-footer">
            <a href="{{ route('backend.crm.reports.kids-balance.filter') }}" class="btn btn-default pull-left">@gt('Resetuj')</a>
            <button type="submit" class="btn btn-primary">@gt('Filtruj')</button>
        </div>
    </div>
</form>