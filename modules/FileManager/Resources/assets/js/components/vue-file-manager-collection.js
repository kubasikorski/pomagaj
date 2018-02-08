Vue.component('file-manager-collection', {

    props: {
        files: {
            required: true,
        },
        images_only: {
            required: false,
        }
    },

    data() {
        return {
            use_files: []
        }
    },

    created() {
        this.use_files = this.files;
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
            file.pivot = {};
            this.use_files.push(file);
        },

        remove(index) {
            this.files.splice(index, 1);
        }
    }

});