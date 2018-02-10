<div class="modal fade" id="kid-photos-modal">
    <div class="modal-dialog">
        <form action="{{ route('backend.crm.kids.photo.store', $model->id) }}" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('post') }}
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">@gt('Wybierz zdjęcie profilowe')</h4>
                </div>
                <div class="modal-body">
                    @include('backend.components.formgroup',['fieldtitle'=>'Wybierz plik','fieldname'=>'photo_file','fieldtype'=>'file','required'=>true])
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
                </div>
            </div>
        </form>
    </div>
</div>