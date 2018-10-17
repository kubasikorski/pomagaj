<div class="text-right">
    <p>Stan środków na subkoncie na dzień {{\Carbon\Carbon::now()->toDateString()}}</p>
    <h5>{{number_format($balance,2,'.','')}} PLN</h5>
</div>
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
            <td>{{$item->tytulem}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
{{$transactions->links('vendor.pagination.bootstrap-4')}}