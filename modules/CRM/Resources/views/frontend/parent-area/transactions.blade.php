<h4>Stan środków na subkoncie na dzień {{\Carbon\Carbon::now()->toDateString()}}: <strong>{{number_format($balance,2,'.','')}} PLN</strong> </h4>
<table class="table table-responsive table-bordered">
    <thead>
    <tr>
        <th>Data operacji</th>
        <th>Wpłata</th>
        <th>Wypłata</th>
        <th>Tytuł</th>
    </tr>
    </thead>
    <tbody>
    @foreach($transactions as $item)
        <tr>
            <td>{{$item->data_operacji}}</td>
            <td>{{$item->wplata}}</td>
            <td>{{$item->wyplata}}</td>
            @if($item->wyplata > 0)
                <td>{{$item->tytulem}}</td>
            @elseif($item->wplata > 0)
                <td>{{$item->kategoria}}</td>
            @endif
        </tr>
    @endforeach
    </tbody>
</table>
{{$transactions->links()}}