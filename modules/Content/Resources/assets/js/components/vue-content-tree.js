Vue.component('content-tree', {

    props: ['node', 'src_parent', 'tree', 'templates'],

    data() {
        return {
            open_nodes: [],
            parent: {
                id: '',
                title: ''
            },
            links: [],
            redirect: null,
            old_parent_id: null,
        }
    },

    created() {
        this.loadLinks();

        this.redirect = this.node.redirect;

        let open_nodes = localStorage.getItem('content_tree');
        this.open_nodes = open_nodes ? open_nodes.split(',') : [];

        if (this.src_parent) {
            this.parent = {
                id: this.src_parent.id,
                title: this.src_parent.title
            }
        } else {
            var old_parent_id = document.getElementById('old_parent_id');
            this.node.old_parent_id = old_parent_id ? old_parent_id.value : null;
        }
    },

    watch: {
        redirect: function (value) {
            if (value != undefined) {
                this.node.redirect = value;
            }
        }
    },

    methods: {
        loadLinks() {
            axios.get('/helper/links').then(response => {
                this.links = response.data;
            });
        },

        resetRedirect() {
            this.redirect = null;
        },

        setParent(item) {
            if (item.id == this.node.id) {
                this.resetParent();
            } else {
                this.parent = {
                    id: item.id,
                    title: item.title
                }
            }
        },

        resetParent() {
            this.parent = {
                id: '',
                title: ''
            };
        },

        setPosition(e) {
            axios.post('/content/tree/position', {
                id: $(e.item).data('id'),
                old_index: e.oldIndex,
                new_index: e.newIndex
            }).then((response) => {
                toastr["success"](response.data);
            });
        },

        setOpen(item) {
            let is_open = _.find(this.open_nodes, i => { return i == item.id });

            if (is_open) {
                this.open_nodes = _.filter(this.open_nodes, i => { return i != item.id });
            } else {
                this.open_nodes.push(item.id);
            }

             localStorage.setItem('content_tree', this.open_nodes.join());
        },

        templateChecked(template) {
            if (this.node.template) {
                return this.node.template == template.slug;
            }

            return template.is_default;
        }
    }
});