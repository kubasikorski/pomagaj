<template>
    <li class="node" :data-id="item.id" :class="node_class">
        <div>
            <i role="presentation" class="icon"></i>

            <i class="fa fa-fw fa-home" v-if="item.is_home"></i>
            <i class="fa fa-fw" :class="{ 'fa-folder': !is_open, 'fa-folder-open': is_open }" v-else-if="is_folder" v-on:click="setOpen(item)"></i>
            <i class="fa fa-fw fa-file" v-else></i>

            {{ item.title }}

            <span class="tools">
                <span class="btn btn-xs btn-link handle" title="Przeciągnij aby zmienić kolejność"><i class="fa fa-arrows"></i></span>
                <button type="button" class="btn btn-xs btn-default" v-on:click="setParent(item)" title="Ustaw jako kategorię nadrzędną"><i class="fa fa-chevron-up"></i></button>
                <a :href="'/content/tree/' + item.id + '/edit'" class="btn btn-xs btn-primary" title="Edytuj"><i class="fa fa-edit"></i></a>

                <a :href="'/content/content/' + item.id" title="Edytuj zawartości" class="btn btn-xs btn-default"><i class="fa fa-file-text-o"></i></a>

                <form method="post" :action="'/content/tree/' + item.id" class="form-delete">
                    <input type="hidden" name="_token" :value="csrf_token">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="button" title="Usuń" class="confirm-delete btn btn-xs btn-danger"><i class="fa fa-fw fa-trash"></i></button>
                </form>
            </span>
        </div>

        <ul v-show="is_open" v-if="is_folder" v-sortable="{handle: '.handle', onUpdate: setPosition}">
            <content-tree-item v-for="item in item.children" :node_id="node_id" :item="item" :key="item.id" :open_nodes="open_nodes" v-on:setparent="setParent" v-on:setposition="setPosition" v-on:setopen="setOpen"></content-tree-item>
        </ul>
    </li>
</template>

<script>
    export default{
        props: ['node_id', 'item', 'open_nodes'],

        computed: {
            node_class() {
                let c = '';

                if (!this.item.is_active || !this.item.is_visible) {
                    c += ' inactive';
                }

                if (this.item.id == this.node_id) {
                    c += ' edit';
                }

                return c;
            },

            is_folder() {
                return this.item.children && this.item.children.length
            },

            is_open() {
                return _.find(this.open_nodes, i => { return i == this.item.id }) > 0 == false;
            },

            csrf_token() {
                return window.app.csrfToken;
            }
        },

        methods: {
            setOpen(item) {
                this.$emit('setopen', item);
            },

            setParent(item) {
                this.$emit('setparent', item);
            },

            setPosition(e) {
                this.$emit('setposition', e);
            }
        }
    }
</script>
