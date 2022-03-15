/**
 * window
 */
window._ = require('lodash');
window.$ = window.jQuery = require('jquery');
window.axios = require('axios');
window.moment = require('moment');
window.Vue = require('vue');
window.Select2 = require('select2');
window.DataTable = require('datatables.net');
window.toastr = require('toastr');

/**
 * libraries & components
 */
require('datatables.net-bs');
require('lightbox2');
require('slick-carousel');
require('eonasdan-bootstrap-datetimepicker');
/**
 * setup
 */
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

/**
 * laravel echo
 */
// import Echo from 'laravel-echo'
// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: 'your-pusher-key'
// });

$(document).ready(function () {
    $(".news_read_more").click(function (e) {
        $('.news_content').slideUp('fast');
        $('#news_content_' + $(this).data('newsid')).slideDown('fast');
        return false;
    });
});


/**
 *  Vue & components
 */

window.fmEvent = new Vue({});
Vue.component('newsletter', require('./components/newsletter.vue'));
const app = new Vue({
    el: '#app'
});