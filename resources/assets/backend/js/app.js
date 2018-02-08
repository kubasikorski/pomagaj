/**
 * window
 */
window._ = require('lodash');
window.$ = window.jQuery = require('jquery');
window.axios = require('axios');
window.moment = require('moment');
window.Select2 = require('select2');
window.Sortable = require('../vendor/sortablejs/sortable');
window.Waves = require('node-waves');
window.toastr = require('toastr');
window.Vue = require('vue');
window.DataTable = require('datatables.net');


/**
 * libraries & components
 */
require('bootstrap-sass');
require('jquery-slimscroll');
require('eonasdan-bootstrap-datetimepicker');
require('bootstrap-tagsinput');
require('datatables.net-bs');
require('./components/mms');


/**
 * setup
 */
moment.locale(window.app.locale);

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

/**
 * modules
 */
require ('../../../../modules/FileManager/Resources/assets/js/module');
require ('../../../../modules/Content/Resources/assets/js/module');


/**
 *  Vue & components
 */

require('./components/vue-sortable');
require('./components/vue-directive-focus');
require('./components/vue-filter-uppercase');

window.fmEvent = new Vue({});

Vue.component('xeditable', require('./components/xeditable.vue'));
Vue.component('datepicker', require('./components/datepicker.vue'));
Vue.component('datetimepicker', require('./components/datetimepicker.vue'));

const app = new Vue({
    el: '#app'
});