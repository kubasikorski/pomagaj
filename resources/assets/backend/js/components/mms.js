$(function () {

    /*
     |--------------------------------------------------------------------------
     | waves
     |--------------------------------------------------------------------------
     */

    Waves.attach('.sidebar-menu a');
    Waves.init();

    /*
     |--------------------------------------------------------------------------
     | ajax setup
     |--------------------------------------------------------------------------
     */

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]')
        }
    });

    /*
     |--------------------------------------------------------------------------
     | sidebar
     |--------------------------------------------------------------------------
     */

    $('.sidebar-toggle').click(function () {
        $('#sidebar').toggleClass('open');
    });

    $('.sidebar-dropdown-toggle').click(function (e) {
        e.preventDefault();

        var $parent = $(this).parent();
        var $ul = $parent.find('.sidebar-dropdown-menu');

        $('#sidebar').find('.sidebar-dropdown.open').each(function (k, item) {
            $(item).find('.sidebar-dropdown-menu').animate({
                height: 'toggle'
            }, 300, function() {
                $(item).removeClass('open');
            });
        });

        if (! $parent.hasClass('open')) {
            $ul.animate({
                height: 'toggle'
            }, 300, function () {
                $parent.addClass('open');
            });
        }
    });

    $('#sidebar').mouseover(function () {
        $(this).removeClass('closed');
    }).mouseout(function () {
        $(this).addClass('closed');
    });

    $('.sidebar-menu').slimScroll({
        height: 'auto',
        color: '#ccc',
        size: '5px',
        borderRadius: 0,
        distance: 0
    });

    /*
     |--------------------------------------------------------------------------
     | confirm delete
     |--------------------------------------------------------------------------
     */

    $(document).on('click', '.confirm-delete', function(e) {
        e.preventDefault();
        var $button = $(this);
        $('#confirm-delete-modal').one('shown.bs.modal', function () {
            $(document).on('click', '#confirm-delete-confirm', function () {
                if ($button.prop('nodeName') == 'A') {
                    window.location.href = $button.attr('href');
                } else {
                    $button.parents('form').submit()
                }
            })
        }).one('hidden.bs.modal', function () {
            $(document).off('click', '#confirm-delete-confirm');
        }).modal('show');
    });

    /*
     |--------------------------------------------------------------------------
     | dismiss modal
     |--------------------------------------------------------------------------
     */

    $(document).on('click', '[data-dismiss-modal]', function () {
        $($(this).data('dismiss-modal')).modal('hide');
    });

    /*
     |--------------------------------------------------------------------------
     | select2
     |--------------------------------------------------------------------------
     */

    $(".select2").select2({
        theme: 'bootstrap'
    });

    /*
     |--------------------------------------------------------------------------
     | date picker
     |--------------------------------------------------------------------------
     */

    $('.date-picker').datetimepicker({
        format: 'YYYY-MM-DD',
        locale: window.app.locale
    });

    $('.date-time-picker').datetimepicker({
        format: 'YYYY-MM-DD HH:mm:ss',
        locale: window.app.locale
    });

    /*
     |--------------------------------------------------------------------------
     | toggle-check
     |--------------------------------------------------------------------------
     */

    $('.toggle-check').change(function (e, parent) {
        if (parent) {
            //
        } else {
            var checked = $(this).prop('checked');
            var check = $(this).data('check');
            $('.' + check).prop('checked', checked);
        }
    });
    $('.parent-check').change(function() {
        var parent = $(this).data('parent');
        var checked = false;
        $('.' + parent).each(function (k, v) {
            if ($(v).prop('checked')) {
                checked = true;
            }
        });
        $('[data-check="' + parent + '"]').prop('checked', checked).trigger('change', 'parent');
    });
});