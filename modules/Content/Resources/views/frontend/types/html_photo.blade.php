@if($cnt->file)
    <div class="row">
        @if($cnt->params['position'] == 'right')
            <div class="col-xs-{{ 12 - $cnt->params['col_xs'] }} col-sm-{{ 12 - $cnt->params['col_sm'] }} col-md-{{ 12 - $cnt->params['col_md'] }} col-lg-{{ 12 - $cnt->params['col_lg'] }}">
                {!! $cnt->content !!}
            </div>
        @endif
        <div class="col-xs-{{ $cnt->params['col_xs'] }} col-sm-{{ $cnt->params['col_sm'] }} col-md-{{ $cnt->params['col_md'] }} col-lg-{{ $cnt->params['col_lg'] }}">
            <p><img src="{{ route('imagecache', ['content_html_photo', $cnt->file->file_name]) }}" alt="{{ $cnt->file->file_name }}" class="img-responsive"></p>
        </div>
        @if($cnt->params['position'] == 'left')
            <div class="col-xs-{{ 12 - $cnt->params['col_xs'] }} col-sm-{{ 12 - $cnt->params['col_sm'] }} col-md-{{ 12 - $cnt->params['col_md'] }} col-lg-{{ 12 - $cnt->params['col_lg'] }}">
                {!! $cnt->content !!}
            </div>
        @endif
    </div>
@else
    {!! $cnt->content !!}
@endif

