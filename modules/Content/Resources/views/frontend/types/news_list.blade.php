@foreach($cnt->render as $list)
    <div class="listitem">
        <div class="title"><a href="#">{{$list->title}}</a></div>
        <div class="details"><span class="date">{{$list->human_date}}</span><span class="badge tecza">CER Tęcza</span></div>
        <div class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nobis dolorum, illum expedita nulla atque et ex saepe porro tenetur, tempore beatae blanditiis neque optio, voluptas consequuntur quo ea rem explicabo. <a href="#">Więcej »</a></div>
    </div>

@endforeach
<hr>
{{$cnt->render->links('vendor.pagination.bootstrap-4')}}