<template>
    <div>
        <input type="hidden" :name="name" v-model="val">
        <vue-slider ref="slider_xs" v-model="val" :data='data' :piecewise-label="true" :formatter="label"></vue-slider>
    </div>
</template>

<script>
    import vueSlider from 'vue-slider-component';

    export default{
        props: ['name', 'value', 'data'],

        data() {
            return {
                val: null,
            }
        },

        components:{
            vueSlider
        },

        created() {
            this.val = this.value;
        },

        methods: {
            label(value) {
                return parseInt((100 / 12) * value) + '%'
            }
        }
    }
</script>
