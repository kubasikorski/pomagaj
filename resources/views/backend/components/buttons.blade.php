@if($slot)
    <div class="col-xs-6 page-title-buttons">
        <div class="hidden-xs hidden-sm">
            {{ $slot }}
        </div>
        <div class="btn-group visible-xs visible-sm pull-right">
            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                @gt('Akcje')
                <span class="caret"></span>
            </button>
            <div class="dropdown-menu">
                {{ $slot }}
            </div>
        </div>
    </div>
@endif