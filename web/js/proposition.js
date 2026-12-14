$(document).on('beforeSubmit', '#form-proposer', function (e) {
    e.preventDefault();
    let $form = $(this);

    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        success: function (res) {
            $('#bandeau-notification')
                .removeClass('alert-cericar-idle alert-success alert-warning alert-danger alert-info')
                .addClass('alert-' + res.type)
                .text(res.message);

            if (res.success) {
                setTimeout(function () {
                    window.location.href = window.location.pathname + '?r=site/profil';
                }, 900);
            }
        },
        error: function () {
            $('#bandeau-notification')
                .removeClass('alert-cericar-idle alert-success alert-warning alert-danger alert-info')
                .addClass('alert-danger')
                .text("Erreur lors de la publication de la proposition du voyage");
        }
    });

    return false;
});