import Form from 'form-backend-validation';
import VueCropper from 'vue-cropperjs';

Vue.component('file-manager', {

    data() {
        return {
            autoload: null,

            view: 'grid',

            dir: null,
            dirs: [],

            tree: [],
            files: [],
            search: '',
            breadcrumbs: [],
            sort: {
                col: 'created_at',
                dir: 'desc'
            },

            state: {
                show_info: false,
                show_crop: false,
                processing: true,
                loaded: false
            },

            dirCreateForm: new Form({
                name: null,
                parent_id: null
            }),

            dirEditForm: new Form({
                index: null,
                id: null,
                name: null,
            }),

            upload: {
                files: [],
                length: 0,
                progress: 0,
                uploaded: false
            },

            selected: {
                list: [],
                type: null,
                check: false
            },

            use: null,

            info: null,

            replace_error: null,

            crop: {
                src: null,
                id: null,
                ow: 0,
                x: 0,
                y: 0,
                w: 0,
                h: 0
            }
        };
    },

    computed: {
        file_list() {
            let files = this.files;

            if (this.search.length > 0) {
                return files.filter(file => {
                    return file.file_name.indexOf(this.search) > -1 || file.title.indexOf(this.search) > -1;
                })
            }

            return files.sort((a, b) => {
                if (a[this.sort.col] < b[this.sort.col])
                    return this.sort.dir == 'asc' ? -1 : 1;
                if (a[this.sort.col] > b[this.sort.col])
                    return this.sort.dir == 'asc' ? 1 : -1;
                return 0;
            });
        }
    },

    created() {
        let view = localStorage.getItem('fm_view');
        if (view) {
            this.view = view;
        }
    },

    mounted() {
        let that = this;
        let dir = localStorage.getItem('fm_dir');

        $('.fm-body').height($(window).height() - 265);

        if ($(this.$el).find('.autoload').val()) {
            this.loadData(dir);
        }

        $('#fm-modal-confirm').on('hide.bs.modal', function () {
            $('.toggle-selected-file').prop('checked', false);
            that.selectedReset();
        });

        $('#fm-modal-dir-create').on('shown.bs.modal', function () {
            that.$refs.dirCreateInput.focus();
        });

        $('#fm-modal-dir-edit').on('shown.bs.modal', function () {
            that.$refs.dirUpdateInput.focus();
        });

        $(document).on('change', '.toggle-selected-file', function () {
            $('.selected-file').prop('checked', !$(this).prop('checked')).trigger('click');
        });


        fmEvent
            .$on('setUse', use => {
                if (this.state.loaded == false) {
                    this.loadData(dir);
                }
                this.use = use;
            })
            .$on('resetUse', () => {
                this.use = null;
            });
    },

    watch: {
        dir: function (value) {
            this.dirCreateForm.parent_id = value ? value.id : null;
        },
        view: function (value) {
            localStorage.setItem('fm_view', value);
        }
    },

    methods: {
        loadData: function (dir) {
            this.selectedReset();
            this.state.show_info = false;
            this.state.show_crop = false;
            this.state.processing = true;

            axios.get('/file-manager/load' + (dir ? '?dir=' + dir : ''))
                .then(response => {
                    let data = response.data;

                    this.dir = data.dir;
                    this.dirs = data.dirs;
                    this.breadcrumbs = data.breadcrumbs;
                    this.files = data.files;

                    localStorage.setItem('fm_dir', this.dir ? this.dir.id : null);

                    this.state.processing = false;
                    this.state.loaded = true;
                });
        },

        fileMoveSelected() {
            if (this.selected.list.length > 0) {
                axios.get('/file-manager/dir/tree')
                    .then(response => {
                        this.tree = response.data;
                        $('#fm-modal-file-move').modal('show');
                    });
            }
        },

        fileSelected(id) {
            this.state.processing = true;

            axios.post('/file-manager/file/move/' + id, {
                list: this.selected.list
            }).then(response => {
                let data = response.data;

                if (data.length > 0) {
                    for (var i = 0; i < data.length; i++) {
                        this.files = this.files.filter((item) => {
                            return item.id != data[i];
                        });
                    }
                }

                $('#fm-modal-file-move').modal('hide');

                this.state.processing = false;
            })
        },

        fileSort(col) {
            if (col == this.sort.col) {
                this.sort.dir = this.sort.dir == 'asc' ? 'desc' : 'asc';
            } else {
                this.sort.dir = 'asc';
            }
            this.sort.col = col;
        },

        fileDelete(id) {
            this.selected.list = [id];
            this.selected.type = 'file';
            $('#fm-modal-confirm').modal('show');
        },

        fileDeleteSelected() {
            this.selected.type = 'file';
            $('#fm-modal-confirm').modal('show');
        },

        fileDestroy: function (list) {
            this.state.processing = true;

            axios.post('/file-manager/file/delete', {
                list: list
            }).then(response => {
                let data = response.data;

                if (data.length > 0) {
                    for (var i = 0; i < data.length; i++) {
                        this.files = this.files.filter((item) => {
                            return item.id != data[i];
                        });
                    }
                    this.state.show_info = false;
                }

                $('#fm-modal-confirm').modal('hide');

                this.state.processing = false;
            });
        },

        fileReplace: function () {
            this.state.processing = true;
            this.replace_error = null;
            let file = document.getElementById('fm_replace_file').files;

            if (file.length) {
                let form = new FormData();
                form.append('file', file[0]);
                form.append('id', this.info.id);

                axios.post('/file-manager/file/replace', form)
                    .then(response => {
                        this.files.splice(this.info.key, 1, response.data);
                        this.info = response.data;
                        this.state.processing = false;
                    })
                    .catch(response => {
                        if (response.status == 409) {
                            this.replace_error = response.data;
                        }
                        this.state.processing = false;
                    });
            }
        },

        dirCreate() {
            $('#fm-modal-dir-create').modal('show');
        },

        dirStore() {
            this.state.processing = true;

            this.dirCreateForm.post('/file-manager/dir')
                .then(dir => {
                    this.dirs.push(dir);
                    $('#fm-modal-dir-create').modal('hide');
                    this.state.processing = false;
                })
                .catch(() => {
                    this.state.processing = false;
                });

        },

        dirEdit(index, dir) {
            this.dirEditForm.index = index;
            this.dirEditForm.id = dir.id;
            this.dirEditForm.name = dir.name;
            $('#fm-modal-dir-edit').modal('show');
            this.$refs.dirUpdateInput.focus();
        },

        dirUpdate() {
            this.state.processing = true;

            this.dirEditForm.post('/file-manager/dir/' + this.dirEditForm.id)
                .then(dir => {
                    this.dirs.splice(this.dirEditForm.index, 1, dir);

                    $('#fm-modal-dir-edit').modal('hide');

                    this.state.processing = false;
                })
                .catch(() => {
                    this.state.processing = false;
                });
        },

        dirDelete(id) {
            this.selected.list = [id];
            this.selected.type = 'dir';
            $('#fm-modal-confirm').modal('show');
        },

        dirDestroy(id) {
            this.state.processing = true;

            axios.delete('file-manager/dir/' + id)
                .then(response => {
                    this.dirs = this.dirs.filter(item => {
                        return item.id != response.data;
                    });

                    $('#fm-modal-confirm').modal('hide');

                    this.state.processing = false;
                });
        },

        uploadFiles() {
            this.upload.files = [];
            this.upload.length = 0;
            this.upload.progress = 0;

            var files = $('#fm_upload_files')[0].files;

            for (let i = 0; i < files.length; i++) {
                this.upload.files.push(files[i]);
                this.upload.length += 1;
            }

            if (this.upload.length) {
                this.upload.uploaded = false;

                var arrayOfPromises = Array.prototype.slice.call(files, 0).map(function (file) {
                    return this.uploadSingleFile(file);
                }.bind(this));

                Promise.all(arrayOfPromises).then(function () {
                    this.upload.uploaded = true;
                    this.$refs.productFilesInput.type = 'text';
                    this.$refs.productFilesInput.type = 'file';
                }.bind(this));
            }
        },

        uploadSingleFile(file) {
            var form = new FormData();
            form.append('file', file);
            form.append('dir', this.dir ? this.dir.id : '');
            axios.post('/file-manager/file/upload', form)
                .then(response => {
                    this.uploadSingleFileCompleted(file, response.data, true);
                })
                .catch(() => {
                    this.uploadSingleFileCompleted(file, null, false);
                });
        },

        uploadSingleFileCompleted(file, response, success) {
            this.upload.files = this.upload.files.filter(item => {
                return item != file;
            });

            this.upload.progress = 100 - (this.upload.files.length * 100 / this.upload.length);

            if (success) {
                this.files.unshift(response);
            }
        },
        addAllToGallery(){
            for (var file in this.file_list) {
                this.useFile(this.file_list[file]);
            }
        },
        useFile(file) {
            if (this.use.element) {

                if (this.use.images_only && file.is_image == false) {
                    return;
                }

                this.use.element.setFile(file);

                let $thumbnail = $(this.$el).find('.thumbnail[data-file-id="' + file.id +'"]');
                $thumbnail.addClass('in-collection animated bounceOut').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function(){
                    $thumbnail.removeClass('animated bounceOut');
                });
            }
        },

        selectedDelete() {
            if (this.selected.list.length > 0) {
                switch (this.selected.type) {
                    case 'dir':
                        this.dirDestroy(this.selected.list[0]);
                        break;
                    case 'file':
                        this.fileDestroy(this.selected.list);
                        break;
                }
            }
        },

        selectedReset() {
            this.selected.list = [];
            this.selected.type = null;
            this.selected.check = false;
        },

        searchReset() {
            this.search = '';
        },

        infoShow(key, info) {
            this.info = info;
            this.info.key = key;

            this.state.show_info = true;
            this.state.show_crop = false;
        },

        infoHide() {
            this.info = null;
            this.state.show_info = false;
            this.state.show_crop = false;
        },

        cropShow(info) {
            this.crop.src = info.web_dir + info.file_name;
            this.crop.id = info.id;

            this.state.show_info = false;
            this.state.show_crop = true;

            setTimeout(() => {
                this.cropUpdate();
            }, 500);
        },

        cropUpdate() {
            let cropper = this.$refs.cropper.cropper;

            this.crop.x = parseInt(cropper.cropBoxData.left);
            this.crop.y = parseInt(cropper.cropBoxData.top);
            this.crop.w = parseInt(cropper.cropBoxData.width);
            this.crop.h = parseInt(cropper.cropBoxData.height);
        },

        cropExecute() {
            this.state.processing = true;
            this.crop.ow = this.$refs.cropper.cropper.containerData.width;

            axios.post('/file-manager/file/crop', this.crop)
                .then(response => {
                    this.files.unshift(response.data);
                    this.cropHide();
                    this.state.processing = false;
                })
                .catch(() => {
                    this.state.processing = false;
                });
        },

        cropHide() {
            this.crop = {
                src: null,
                id: null,
                ow: 0,
                x: 0,
                y: 0,
                w: 0,
                h: 0
            };

            this.state.show_info = false;
            this.state.show_crop = false;
        }
    }

});