{{--@if(isset($node->ancestors) && count($node->ancestors)>0)--}}
{{--    <i class="fa fa-arrow-left"></i>--}}
{{--    @foreach($node->ancestors as $anc)--}}
{{--        <a href="{{route('frontend.parent-area.elearning.getNode',[$lang,$anc->id])}}">{{$anc->title}}</a> /--}}
{{--    @endforeach--}}
{{--    <hr>--}}
{{--@endif--}}
@if($use_node->parent()->first())
    <a href="{{route('frontend.parent-area.elearning.getNode',[$lang,$use_node->parent()->first()->id])}}"><i
                class="fa fa-backward"></i> wstecz</a>
    <hr>
@endif


@foreach($child_nodes as $nodex)
    @if(($check_grants && $nodex->hasKidGrants($kid->id)) || !$check_grants)
        <div class="row">
            <div class="col-xs-1 col-md-1">
                <img style="width:50px;" src="/frontend/images/elearning/folder-icon.png">
            </div>
            <div class="col-xs-11 col-md-11">
                <a href="{{route('frontend.parent-area.elearning.getNode',[$lang,$nodex->id])}}">{{$nodex->title}}</a>
            </div>
        </div>
    @endif
@endforeach