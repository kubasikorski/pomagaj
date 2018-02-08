<template>
    <div class="input-group">
        <input type="text" class="form-control" v-model="value" v-on:keyup.enter="save">
        <span class="input-group-btn">
        <button type="button" class="btn btn-default" v-on:click="save" :disabled="saving == true">
            <i class="fa fa-fw fa-save" v-show="saving == false"></i>
            <i class="fa fa-fw fa-spinner fa-spin" v-show="saving == true"></i>
        </button>
      </span>
    </div>
</template>

<script>
    export default {
        props: ['model', 'id', 'url'],

        data() {
            return {
                saving: false,
                value: this.model
            }
        },

        methods: {
            save() {
                this.saving = true;
                axios.post(this.url, {
                    id: this.id,
                    value: this.value,
                }).then(response => {
                    this.saving = false;
                });
            }
        }
    }
</script>
