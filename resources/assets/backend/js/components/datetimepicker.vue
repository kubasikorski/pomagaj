<template>
    <div>
        <date-picker :id="id" :name="name" :value="value" :config="config"></date-picker>
    </div>
</template>

<script>
    import datePicker from 'vue-bootstrap-datetimepicker';

    export default {
        props: ['id', 'name', 'value'],

        components:{
            datePicker,
        },

        data() {
            return {
                date: new Date(),
                config: {
                    format: 'YYYY-MM-DD HH:mm:ss',
                    useCurrent: false,
                }
            }
        }
    }
</script>
