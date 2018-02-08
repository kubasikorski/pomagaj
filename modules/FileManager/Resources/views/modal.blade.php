<div class="modal fade" id="file-manager-modal">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">@gt('Magazyn plików')</h4>
            </div>
            <div class="modal-body">
                @include('filemanager::body')
            </div>
        </div>
    </div>
</div>