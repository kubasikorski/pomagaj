/**
 * window
 */
window._ = require('lodash');
window.axios = require('axios');
window.Vue = require('vue');
window.$ = window.jQuery = require('jquery');


/**
 * libraries & components
 */
require('bootstrap-sass');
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


/**
 *  Vue & components
 */

window.fmEvent = new Vue({});

const app = new Vue({
    el: '#app'
});