<table class="table">
    <thead>
    <tr>
        <th>Data certyfikatu</th>
        <th>Początek</th>
        <th>Koniec</th>
    </tr>
    </thead>
    <tbody>
    @foreach($model->certificates as $item)
        <tr>
            <td>{{$item->certificate_date}}</td>
            <td>{{$item->begin_date}}</td>
            <td>{{$item->end_date}}</td>
        </tr>
    @endforeach
    </tbody>
</table>