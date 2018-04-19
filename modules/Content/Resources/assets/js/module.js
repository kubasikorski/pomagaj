require('./components/vue-content-tree');
require('./components/vue-content-content');

Vue.component('content-tree-item', require('./components/vue-content-tree-item.vue'));
Vue.component('content-gallery-slider', require('./components/vue-content-gallery-slider.vue'));
Vue.component('content-html-photo-slider', require('./components/vue-content-html-photo-slider.vue'));

$(function () {
    $('.datepicker').datetimepicker({
        locale: 'pl',
        format: 'YYYY-MM-DD'
    });
    $('.datetimepicker').datetimepicker({
        locale: 'pl',
        format: 'YYYY-MM-DD hh:mm:ss'
    });
});