<template>
    <div>
        <div class="file-manager-file">
            <button type="button" class="btn btn-block btn-success browse" v-on:click="showBrowser"><i class="fa fa-hdd-o"></i> Wybierz zdjęcie</button>
            <div class="file-manager-file-thumbnail" v-if="use_file">
                <img :src="use_file.web_dir + use_file.file_name" alt="">
                <div class="input-group input-group-sm">
                    <input type="hidden" :name="name" v-model="use_file.id" :disabled="disabled == true">
                    <input type="text" class="form-control src" readonly :value="use_file.web_dir + use_file.file_name">
                    <div class="input-group-btn">
                        <button type="button" class="btn btn-danger" v-on:click="resetFile"><i class="fa fa-times"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            name: {
                required: true,
            },
            file: {
                required: true,
            },
            images_only: {
                required: false,
            },
            disabled: {
                required: false,
                default: false
            }
        },

        data() {
            return {
                use_file: null
            }
        },

        created() {
            this.use_file = this.file;
        },

        methods: {
            showBrowser() {
                fmEvent.$emit('setUse', {
                    element: this,
                    images_only: this.images_only
                });

                $('#file-manager-modal').modal('show');
            },

            setFile(file) {
                this.use_file = file;

                fmEvent.$emit('resetUse');

                $('#file-manager-modal').modal('hide');
            },

            resetFile() {
                this.use_file = null;
            }
        }
    }
</script>
