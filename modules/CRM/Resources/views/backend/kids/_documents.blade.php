@if(count($model->documents) > 0)
    <table class="table">
        <thead>
        <tr>
            <th>Nazwa dokumentu</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($model->documents as $item)
            <tr>
                <td>
                    <a href="{{ route('backend.crm.kids.documents.download',[$item->id]) }}">{{$item->document_name}}</a>
                </td>
                <td class="action">
                    <a href="{{ route('backend.crm.kids.documents.download',[$item->id]) }}"
                       class="btn btn-xs btn-primary"><i
                                class="fa fa-fw fa-download"></i></a>
                    @if($view=='edit')
                    <form method="post"
                          action="{{ route('backend.crm.kids.documents.destroy',[$model->id ,$item->id]) }}"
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
    <p>Lista dokumentów tego dziecka jest pusta...</p>
@endif