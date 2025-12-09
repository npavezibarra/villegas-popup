jQuery(document).ready(function ($) {
    $('#villegas-popup-close').on('click', function () {
        $('#villegas-popup-overlay').fadeOut();
    });

    // Optional: Close when clicking outside content
    $('#villegas-popup-overlay').on('click', function (e) {
        if (e.target.id === 'villegas-popup-overlay') {
            $(this).fadeOut();
        }
    });
});
