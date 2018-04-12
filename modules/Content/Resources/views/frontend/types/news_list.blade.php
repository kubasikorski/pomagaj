@foreach($cnt->render as $list)
    {{$list->human_date}} {{$list->title}}
    <br>
@endforeach
<hr>
{{$cnt->render->links('vendor.pagination.bootstrap-4')}}