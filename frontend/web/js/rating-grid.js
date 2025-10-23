/** @param {jQuery} $ jQuery Object */

!function($) {
    console.log(123);


    $(document).ready(function(){
        var $pjax = $('#trips'),
            $list = $('.trips-list'),
            pjaxStashKeys = [],
            pjaxReload = function () {
                $.pjax.reload({
                    container: '#some_pjax_id',
                    type: 'POST'
                });
            };

        // pjax
        // ---------------------------------------

        $pjax.on('pjax:start', function (event, xhr, settings) {
            pjaxStashKeys = $list.find('.grid-view').yiiGridView('getSelectedRows');
        });

        $pjax.on('pjax:end', function(event, xhr, options) {
            if (pjaxStashKeys && pjaxStashKeys.length) {
                $list.find('.grid-view').find('input[name="selection[]"]').each(function () {
                    var $el = $(this);
                    if (pjaxStashKeys.indexOf($el.closest('tr').data('key')) !== -1) {
                        $el.prop('checked', true).trigger('change');
                    }
                });
            }
        })
        $('#list-refresh').click(function () {
            pjaxReload();
        });
        setInterval(pjaxReload, 60000);

        $('[data-toggle=\'tooltip\']').each(function() {
            var $this = $(this);
            $this.tooltip({
                customClass: $this.data('tooltip-class')
            });
        });
    });
}(jQuery);
