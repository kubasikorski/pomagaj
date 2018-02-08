;(function () {

    var vueSortable = {};
    var Sortable = window.Sortable;

    if (!Sortable) {
        throw new Error('[vue-sortable] cannot locate Sortable.js.')
    }

    vueSortable.config = {};

    vueSortable.install = function (Vue) {

        Vue.directive('sortable', {
            bind: function (el, binding) {
                options = binding.value || {};

                var sortable = new Sortable(el, options);
            }
        });
    };

    if (window.Vue) {
        window.vueSortable = vueSortable;
        Vue.use(vueSortable)
    }

})();