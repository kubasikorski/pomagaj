@if(count($model->transactions)>0)
    <table class="table table-responsive table-bordered">
        <thead>
        <tr>
            <th colspan="4">
                <strong>Saldo: {{$model->balance}} PLN</strong>
            </th>
        </tr>
        <tr>
            <th>Data</th>
            <th>Tytułem</th>
            <th>Wpłata</th>
            <th>Wypłata</th>
        </tr>
        </thead>
        <tbody>
        @foreach($model->transactions as $item)
            <tr>
                <td>{{$item->data_operacji}}</td>
                <td>{{$item->tytulem}}</td>
                <td>{{$item->wplata}}</td>
                <td>{{$item->wyplata}}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td colspan="4">
                <strong>Saldo: {{$model->balance}} PLN</strong>
            </td>
        </tr>
        </tfoot>
    </table>
@else
    <p>Lista transakcji jest pusta...</p>
@endif