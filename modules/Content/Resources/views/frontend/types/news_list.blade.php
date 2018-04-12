@foreach($cnt->render as $list)
    {{$list->human_date}} {{$list->title}}
    <br>
@endforeach