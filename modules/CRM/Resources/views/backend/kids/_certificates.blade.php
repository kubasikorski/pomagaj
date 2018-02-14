@if(count($model->certificates) > 0)
    <table class="table">
        <thead>
        <tr>
            <th>Data certyfikatu</th>
            <th>Początek</th>
            <th>Koniec</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($model->certificates as $item)
            <tr>
                <td>{{$item->certificate_date}}</td>
                <td>{{$item->begin_date}}</td>
                <td>{{$item->end_date}}</td>
                <td class="action">
                    @if($view=='edit')
                        <form method="post"
                              action="{{ route('backend.crm.kids.certificates.destroy',[$model->id ,$item->id]) }}"
                              class="form-delete">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <button type="button" class="confirm-delete btn btn-xs btn-danger"><i
                                        class="fa fa-fw fa-trash"></i></button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <p>Lista certyfikatów tego dziecka jest pusta...</p>
@endif