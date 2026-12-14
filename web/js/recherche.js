$(document).on('beforeSubmit', '#form-recherche', function (e) {
    e.preventDefault();

    let $form = $(this);

    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        success: function (reponse) {
            $('#resultats-voyages').html(reponse.html);

            $('#bandeau-notification')
                .removeClass('alert-cericar-idle alert-success alert-warning alert-danger')
                .addClass('alert-' + reponse.type)
                .text(reponse.message);
        },
        error: function () {
            $('#bandeau-notification')
                .removeClass('alert-cericar-idle alert-success alert-warning')
                .addClass('alert-danger')
                .text('Erreur serveur lors de la recherche.');
        }
    });

    return false;
});