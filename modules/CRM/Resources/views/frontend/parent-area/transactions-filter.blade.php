<form action="{{ route('frontend.parent-area.transactions.filter',[$lang]) }}" method="post">
    {{ csrf_field() }}
    {{ method_field('post') }}
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="filter_data_operacji_od">@gt('Data od')</label>
                <input type="text" name="filter[data_operacji_od]" value="{{ $filter['data_operacji_od'] or '' }}"
                       id="filter_data_operacji_od"
                       class="form-control datepicker">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="filter_data_operacji_do">@gt('Data do')</label>
                <input type="text" name="filter[data_operacji_do]" value="{{ $filter['data_operacji_do'] or '' }}"
                       id="filter_data_operacji_do"
                       class="form-control datepicker">
            </div>
        </div>
        <div class="col-md-12">
            <a href="{{ route('frontend.parent-area.transactions.filter',[$lang]) }}" class="btn btn-danger">@gt('Resetuj')</a>
            <button type="submit" class="btn btn-primary">@gt('Filtruj')</button>
        </div>
    </div>
</form>
<br><br>