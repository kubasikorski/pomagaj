<file-manager inline-template>
    <div class="fm-body" v-cloak>
        <input type="hidden" class="autoload" value="{{ $autoload or '' }}">
        <div class="fm-tree">
            <div class="content">
                <ul class="fa-ul">
                    <li v-show="dir">
                        <a v-on:click="loadData(dir.parent_id)"><i class="fa-li fa fa-level-up"></i>&nbsp;</a>
                    </li>
                    <li v-for="(dir, index) in dirs">
                        <a class="dir-del pull-right" v-on:click="dirDelete(dir.id)"><i class="fa fa-trash"></i></a>
                        <a class="dir-edit" v-on:click="dirEdit(index, dir)"><i class="fa fa-pencil-square"></i></a>
                        <a class="dir" v-on:click="loadData(dir.id)">
                            <i class="fa-li fa fa-folder"></i>
                            @{{ dir.name }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="fm-tools">
            <div class="content">
                <div class="form-inline pull-right">
                    <input class="form-control input-sm" type="text" placeholder="@gt('fm_search')" v-model="search">
                    <button class="close search-reset" type="button" v-on:click="searchReset"><span aria-hidden="true">×</span></button>
                </div>
                <button type="button" class="btn btn-sm btn-default hidden-md hidden-lg" data-toggle="collapse" data-target=".fm-tree">
                    <i class="fa fa-bars"></i>
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-default" v-on:click="view='grid'" :class="{ active: view == 'grid' }" :disabled="state.processing == true">
                        <i class="fa fa-th-large"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-default" v-on:click="view='list'" :class="{ active: view == 'list' }" :disabled="state.processing == true">
                        <i class="fa fa-list"></i>
                    </button>
                </div>
                <label class="btn btn-sm btn-primary btn-fm-upload" title="@gt('fm_upload_files')" :disabled="state.processing == true">
                    <input id="fm_upload_files" type="file" name="file" multiple v-on:change="uploadFiles" ref="productFilesInput">
                    <i class="fa fa-btn fa-upload"></i>
                    <span class="visible-lg-inline">@gt('fm_upload_files')</span>
                </label>
                <button type="button" class="btn btn-sm btn-primary" title="@gt('fm_create_dir')" :disabled="state.processing == true" v-on:click="dirCreate">
                    <i class="fa fa-btn fa-folder-o"></i>
                    <span class="visible-lg-inline">@gt('fm_create_dir')</span>
                </button>
                <button type="button" class="btn btn-sm btn-default" title="@gt('fm_reload')" v-on:click="loadData(dir ? dir.id : null)" :disabled="state.processing == true">
                    <i class="fa fa-btn fa-refresh"></i>
                    <span class="visible-lg-inline">@gt('fm_reload')</span>
                </button>
                <i v-show="state.processing" class="fa fa-spinner fa-pulse"></i>
            </div>
        </div>

        <div class="fm-breadcrumbs">
            <a v-on:click="loadData(null)">@gt('fm_root_dir')</a>
            <a v-for="item in breadcrumbs" v-on:click="loadData(item.id)">@{{ item.name }}</a>
            <a v-if="dir" v-on:click="loadData(dir.id)">@{{ dir.name }} <small style="color:#aaa;">(@{{ dir.id }})</small></a>
        </div>

        <div class="fm-files">

            <div class="fm-list"><a id="fm-top"></a>
                <div class="fm-upload content" v-show="upload.files.length > 0">
                    <div class="progress">
                        <div class="progress-bar progress-bar-success" role="progressbar" :style="{ 'width': upload.progress + '%' }"></div>
                    </div>
                </div>

                <div class="content">
                    <div class="list-tools" v-show="view == 'list'">
                        <div class="pull-right">
                            <button class="btn btn-xs btn-success" type="button" v-on:click="addAllToGallery()">
                                <i class="fa fa-plus"></i>
                                <span class="hidden-xs">Dodaj wszystkie</span>
                            </button>
                            <button class="btn btn-xs btn-success" type="button" v-on:click="fileMoveSelected()">
                                <i class="fa fa-reply"></i>
                                <span class="hidden-xs">@gt('fm_move_files')</span>
                            </button>
                            <button class="btn btn-xs btn-danger" type="button" @click="fileDeleteSelected()">
                                <i class="fa fa-trash"></i>
                                <span class="hidden-xs">@gt('fm_delete_selected')</span>
                            </button>
                        </div>
                        <label class="checkbox-inline">
                            <input class="toggle-selected-file" type="checkbox" v-model="selected.check"><small>@gt('fm_toggle_select')</small>
                        </label>
                        <hr>
                    </div>
                    <div class="row">
                        <div class="col-xs-9 col-xs-offset-3" v-show="view == 'list'">
                            <div class="row list-sort">
                                <div class="col-xs-4">
                                    <a href="#" v-on:click.prevent="fileSort('file_name')">
                                        <i class="fa fa-sort" :class="{ 'fa-sort-asc': sort.col == 'file_name' && sort.dir == 'asc', 'fa-sort-desc': sort.col == 'file_name' && sort.dir == 'desc' }"></i>
                                        Nazwa
                                    </a>
                                </div>
                                <div class="col-md-2 hidden-xs hidden-sm text-right">
                                    <a href="#" v-on:click.prevent="fileSort('size')">
                                        <i class="fa fa-sort" :class="{ 'fa-sort-asc': sort.col == 'size' && sort.dir == 'asc', 'fa-sort-desc': sort.col == 'size' && sort.dir == 'desc' }"></i>
                                        Rozmiar
                                    </a>
                                </div>
                                <div class="col-md-3 hidden-xs hidden-sm text-right">
                                    <a href="#" v-on:click.prevent="fileSort('created_at')">
                                        <i class="fa fa-sort" :class="{ 'fa-sort-asc': sort.col == 'created_at' && sort.dir == 'asc', 'fa-sort-desc': sort.col == 'created_at' && sort.dir == 'desc' }"></i>
                                        Data dodania
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div v-for="(file, index) in file_list" :class="{ 'fm-view-list col-xs-12': view == 'list', 'fm-view-grid col-xs-6 col-sm-4 col-lg-3 col-xlg-2': view == 'grid' }">
                            <div class="row">
                                <div class="col-xs-1" v-show="view == 'list'">
                                    <input type="checkbox" class="selected-file" v-model="selected.list" :value="file.id"/>
                                </div>
                                <div :class="{ 'col-xs-2': view == 'list', 'col-xs-12': view == 'grid' }">
                                    <div class="thumbnail" :data-file-id="file.id">
                                        <div class="fm-img"
                                             :style="{ 'background-image': 'url(/modules/filemanager/images/' + file.extension + '-icon-48x48.png)' }"
                                             :class="{ 'no-icon': file.is_image == true, 'use-tiny': use && use.type=='tiny' }"
                                             :data-tiny="file.web_dir + file.file_name"
                                             v-on:click="useFile(file)">
                                            <img :src="file.web_dir + 'thumb_' + file.file_name" :alt="file.title" v-if="file.is_image">
                                            <div class="fm-name" v-if="view == 'grid' && file.is_image == false">
                                                @{{ file.file_name }}
                                            </div>
                                        </div>
                                        <div class="caption" v-if="view == 'grid'">
                                            <button type="button" class="btn btn-xs btn-default" title="@gt('fm_edit')" v-on:click="infoShow(index, file)">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-xs btn-default" title="@gt('fm_crop')" v-if="file.is_image" v-on:click="cropShow(file)">
                                                <i class="fa fa-crop"></i>
                                            </button>
                                            <a :href="file.download" class="btn btn-xs btn-default" title="@gt('fm_download')">
                                                <i class="fa fa-download"></i>
                                            </a>
                                            <button type="button" class="btn btn-xs btn-danger pull-right" title="@gt('fm_delete')" v-on:click.prevent="fileDelete(file.id)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-9" v-if="view == 'list'">
                                    <div class="row">
                                        <div class="col-xs-4">
                                            <strong>@{{ file.file_name }}</strong>
                                        </div>
                                        <div class="col-md-2 hidden-xs hidden-sm text-right">
                                            @{{ file.pretty_size }}
                                        </div>
                                        <div class="col-md-3 hidden-xs hidden-sm text-right">
                                            @{{ file.created_at }}
                                        </div>
                                        <div class="col-xs-8 col-md-3 text-right">
                                            <button type="button" class="btn btn-xs btn-default" title="@gt('fm_edit')" v-on:click="infoShow(index, file)">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-xs btn-default" title="@gt('fm_crop')" v-if="file.is_image" v-on:click="cropShow(file)">
                                                <i class="fa fa-crop"></i>
                                            </button>
                                            <a :href="file.download" class="btn btn-xs btn-default" title="@gt('fm_download')">
                                                <i class="fa fa-download"></i>
                                            </a>
                                            <button class="btn btn-xs btn-danger" title="@gt('fm_delete')" v-on:click="fileDelete(file.id)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="fm-info" v-if="info && state.show_info">
                <div class="content">
                    <p class="text-right">
                        <button type="button" class="btn btn-xs btn-default pull-left" v-on:click="infoHide">
                            <i class="fa fa-arrow-left"></i>
                        </button>
                        <button type="button" class="btn btn-xs btn-primary use-file" title="@gt('fm_put')" v-if="use">
                            <i class="fa fa-btn fa-share"></i>
                            <span class="visible-lg-inline">@gt('fm_put')</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-success" title="@gt('fm_crop')" v-if="info.is_image" v-on:click="cropShow(info)">
                            <i class="fa fa-btn fa-crop"></i>
                            <span class="visible-lg-inline">@gt('fm_crop')</span>
                        </button>
                        <a :href="info.download" class="btn btn-xs btn-success" title="@gt('fm_download')">
                            <i class="fa fa-btn fa-download"></i>
                            <span class="visible-lg-inline">@gt('fm_download')</span>
                        </a>
                        <button type="button" class="btn btn-xs btn-danger" title="@gt('fm_delete')" v-on:click="fileDelete(info.id)">
                            <i class="fa fa-btn fa-trash"></i>
                            <span class="visible-lg-inline">@gt('fm_delete')</span>
                        </button>
                    </p>
                    <div class="row">
                        <div class="col col-sm-12 col-sm-3">
                            <img :src="info.web_dir + 'preview_' + info.file_name" :alt="info.title" class="img-responsive" v-if="info.is_image">
                        </div>
                        <div class="col col-sm-6 col-md-4">
                            <dt>@gt('fm_file_name')</dt>
                            <dd>@{{ info.file_name }}</dd>
                            <dt>@gt('fm_file_type')</dt>
                            <dd>@{{ info.mime_type }}</dd>
                            <dt>@gt('fm_uploaded_at')</dt>
                            <dd>@{{ info.created_at }}</dd>
                            <dt>@gt('fm_file_size')</dt>
                            <dd>@{{ info.pretty_size }}</dd>
                            <dt v-if="info.is_image == true">@gt('fm_dimensions')</dt>
                            <dd v-if="info.is_image == true">@{{ info.image_width }} x @{{ info.image_height }}</dd>
                        </div>
                        <div class="col col-sm-6 col-md-5">
                            <div class="form-group">
                                <label class="control-label" for="fm-url">URL</label>
                                <input class="form-control input-sm" id="fm-url" type="text" :value="info.web_dir + info.file_name" readonly>
                            </div>
                            <div class="form-group">
                                <div class="alert alert-warning alert-dismissible" v-if="replace_error">
                                    <button type="button" class="close" data-dismiss="alert">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                    @{{ replace_error }}
                                </div>
                                <div class="btn btn-sm btn-primary btn-fm-upload">
                                    <input type="file" name="file" id="fm_replace_file" v-on:change="fileReplace">
                                    <i class="fa fa-upload"></i>
                                    @gt('fm_replace_file')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="fm-crop content" v-if="crop.src && state.show_crop === true">
                <p>
                    <button type="button" class="btn btn-xs btn-default" v-on:click="cropHide()">
                        <i class="fa fa-arrow-left"></i>
                    </button>
                    <button type="button" class="btn btn-primary pull-right btn-xs" title="@gt('fm_crop')" v-if="crop.w" v-on:click="cropExecute">
                        <i class="fa fa-btn fa-crop"></i>
                        <span class="visible-lg-inline">@gt('fm_crop')</span>
                    </button>
                </p>

                <div class="row" v-if="crop.src">
                    <div class="col-xs-3">
                        <dl class="dl-horizontal">
                            <dt>@gt('fm_crop_x')</dt>
                            <dd v-text="crop.x"></dd>
                            <dt>@gt('fm_crop_y')</dt>
                            <dd v-text="crop.y"></dd>
                        </dl>
                    </div>
                    <div class="col-xs-3">
                        <dl class="dl-horizontal">
                            <dt>@gt('fm_crop_w')</dt>
                            <dd v-text="crop.w"></dd>
                            <dt>@gt('fm_crop_h')</dt>
                            <dd v-text="crop.h"></dd>
                        </dl>
                    </div>
                </div>

                <div>
                    <vue-cropper
                            :guides=true
                            :scalable=false
                            :zoomable=false
                            :view-mode=2
                            :background=true
                            :src=crop.src
                            :cropmove=cropUpdate
                            ref="cropper"
                            drag-mode="crop"
                            alt="Source Image">
                    </vue-cropper>
                </div>
            </div>

            <div class="modal fade in-modal" id="fm-modal-dir-create">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss-modal="#fm-modal-dir-create"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title">@gt('fm_create_dir')</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-horizontal">
                                <div class="form-group" :class="{ 'has-error': dirCreateForm.errors.has('name') }">
                                    <label class="col-xs-2 control-label">Nazwa</label>
                                    <div class="col-xs-10">
                                        <input class="form-control" type="text" v-model="dirCreateForm.name" v-on:keyup.enter="dirStore" ref="dirCreateInput">
                                        <div class="help-block" v-show="dirCreateForm.errors.has('name')">
                                            @{{ dirCreateForm.errors.first('name') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-default" type="button" data-dismiss-modal="#fm-modal-dir-create">@gt('fm_cancel')</button>
                            <button class="btn btn-primary" type="button"  v-on:click="dirStore" :disabled="dirCreateForm.busy">@gt('fm_create_dir')</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade in-modal" id="fm-modal-dir-edit">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss-modal="#fm-modal-dir-edit"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title">@gt('fm_edit_dir')</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-horizontal">
                                <div class="form-group" :class="{ 'has-error': dirEditForm.errors.has('name') }">
                                    <label class="col-xs-2 control-label">@gt('fm_name')</label>
                                    <div class="col-xs-10">
                                        <input class="form-control" type="text" v-model="dirEditForm.name" v-on:keyup.enter="dirUpdate" ref="dirUpdateInput">
                                        <div class="help-block" v-show="dirEditForm.errors.has('name')">
                                            @{{ dirEditForm.errors.first('name') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-default" type="button" data-dismiss-modal="#fm-modal-dir-edit">@gt('fm_cancel')</button>
                            <button class="btn btn-primary" type="button"  v-on:click="dirUpdate" :disabled="dirEditForm.busy">@gt('fm_save')</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade in-modal" id="fm-modal-file-move">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss-modal="#fm-modal-file-move"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title">@gt('fm_move_files')</h4>
                        </div>
                        <div class="modal-body">
                            <ul class="list-unstyled">
                                <li v-for="node in tree">
                                    <span v-for="d in node.depth">&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                    <a href="#" v-on:click.prevent="fileSelected(node.id)">
                                        <i class="fa fa-folder"></i>
                                        @{{ node.name }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-default" type="button" data-dismiss-modal="#fm-modal-file-move">@gt('fm_cancel')</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade in-modal" id="fm-modal-confirm">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close close-modal" type="button" data-dismiss-modal="#fm-modal-confirm"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title">@gt('fm_confirm_delete')</h4>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-default" type="button" data-dismiss-modal="#fm-modal-confirm">@gt('fm_cancel')</button>
                            <button class="btn btn-danger" type="button" v-on:click="selectedDelete">@gt('fm_delete')</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</file-manager>