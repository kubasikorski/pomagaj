<div class="modal fade" id="kid-certificates-modal">
    <div class="modal-dialog">
        <form action="{{ route('backend.crm.kids.certificates.store', $model->id) }}" method="post">
            {{ csrf_field() }}
            {{ method_field('post') }}
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">@gt('Orzeczenie o niepełnosprawności')</h4>
                </div>
                <div class="modal-body">
                    @include('crm::backend.kids._certform')
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">@gt('Utwórz wpis')</button>
                </div>
            </div>
        </form>
    </div>
</div>