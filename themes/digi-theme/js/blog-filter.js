jQuery(document).ready(function ($) {

    $('.blog-filter').click(function () {

        let category = $(this).data('category');

        $('.blog-filter').removeClass('bg-green-600 text-white');
        $('.blog-filter').addClass('bg-white text-green-600');

        $(this)
            .removeClass('bg-white text-green-600')
            .addClass('bg-green-600 text-white');

        $.ajax({
            url: blog_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'filter_blogs',
                category: category
            },
            beforeSend: function () {
                $('#blog-results').html('<p class="text-center">Loading...</p>');
            },
            success: function (response) {
                $('#blog-results').html(response);
            }
        });

    });

});