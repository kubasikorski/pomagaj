<file-manager-collection :files='{!! $model->files !!}' inline-template v-cloak>
    <div>
        <hr v-if="use_files.length > 0">
        <div v-sortable="{handle: '.handle'}">
            <div v-for="(file_item, index) in use_files">
                <input type="hidden" name="file_item[id][]" :value="file_item.id">
                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <img style="width:100px;" :src="file_item.web_dir + file_item.file_name">
                            <input type="text" class="form-control src" readonly :value="file_item.web_dir + file_item.file_name">
                        </div>

                        <div class="form-group">
                            <input type="text" name="file_item[title][]" :value="file_item.pivot.title" class="form-control" placeholder="@gt('Tytuł')">
                        </div>
                        <div class="form-group">
                            <input type="text" name="file_item[link_url][]" :value="file_item.pivot.link_url" class="form-control" placeholder="@gt('Link url')">
                        </div>
                    </div>

                    <div class="col-md-2 text-right">
                        <span class="btn btn-sm btn-link handle"><i class="fa fa-arrows"></i></span>
                        <button type="button" class="btn btn-sm btn-danger" v-on:click="remove(index)"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
                <hr>
            </div>
        </div>
        <button type="button" class="btn btn-success" v-on:click="showBrowser">@gt('Przeglądaj')</button>
    </div>
</file-manager-collection>