Vue.component('content-content', {

    props: ['node', 'tree', 'model'],

    data() {
        return {
            open_nodes: []
        }
    },

    computed: {
        sortableOptions() {
            return {
                handle: '.content-handle',
                store: {
                    get: () => {
                        return [];
                    },
                    set: sortable => {
                        axios.post('/content/content/position', {
                            position: sortable.toArray()
                        }).then(response => {
                            toastr["success"](response.data);
                        });
                    }
                }
            };
        }
    },

    created() {
        let that = this;
        let open_nodes = localStorage.getItem('content_tree');
        this.open_nodes = open_nodes ? open_nodes.split(',') : [];

        $(document).on('change', '.content_is_active', function() {
            that.setStatus($(this).data('id'), $(this).prop('checked'))
        });
    },

    methods: {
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

        setParent(item) {
            //
        },

        setStatus(id, is_active) {
            axios.get('/content/content/status/' + id + '/' + (is_active ? 1 : 0)).then((response) => {
                console.log(id, this.model.id);
                if (this.model && this.model.id == id) {
                    $('#content_is_active').prop('checked', response.data);
                }
            });
        }
    }
});