{{--@if(isset($node->ancestors) && count($node->ancestors)>0)--}}
{{--    <i class="fa fa-arrow-left"></i>--}}
{{--    @foreach($node->ancestors as $anc)--}}
{{--        <a href="{{route('frontend.parent-area.elearning.getNode',[$lang,$anc->id])}}">{{$anc->title}}</a> /--}}
{{--    @endforeach--}}
{{--    <hr>--}}
{{--@endif--}}
@foreach($child_nodes as $node)
    <div class="row">
        <div class="col-xs-1 col-md-1">
            <img style="width:50px;" src="/frontend/images/elearning/folder-icon.png">
        </div>
        <div class="col-xs-11 col-md-11">
            <a href="{{route('frontend.parent-area.elearning.getNode',[$lang,$node->id])}}">{{$node->title}}</a>
        </div>
    </div>
@endforeach