<form action="{{ route('backend.content.news.filter') }}" method="post">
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
                        <label for="filter_group_id">@gt('Grupa')</label>
                        <select name="filter[group_id]" id="filter_group_id"
                                class="form-control select2">
                            <option value=""> - wybierz grupę -</option>
                            @foreach($groups as $group)
                                <option @if( isset($filter['group_id']) && $filter['group_id'] == $group->id)selected
                                        @endif value="{{$group->id}}"> {{$group->name}}</option>
                            @endforeach
                        </select>

                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_search_text">@gt('Szukaj w treści')</label>
                        <input type="text" name="filter[search_text]" value="{{ $filter['search_text'] or '' }}"
                               id="filter_search_text"
                               class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_date_from">@gt('Data od')</label>
                        <input type="text" name="filter[date_from]" value="{{ $filter['date_from'] or '' }}"
                               id="filter_date_from"
                               class="form-control datepicker">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_date_to">@gt('Data do')</label>
                        <input type="text" name="filter[date_to]" value="{{ $filter['date_to'] or '' }}"
                               id="filter_date_to"
                               class="form-control datepicker">
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <a href="{{ route('backend.content.news.filter') }}"
                   class="btn btn-default pull-left">@gt('Resetuj')</a>
                <button type="submit" class="btn btn-primary">@gt('Filtruj')</button>
            </div>
        </div>
    </div>
</form>