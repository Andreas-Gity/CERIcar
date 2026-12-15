$(document).on('click', '.btn-reserver', function () {
    let $btn = $(this);
    let $carte = $btn.closest('.card-voyage');
    let $badge = $carte.find('.badge-places');

    $btn.prop('disabled', true);

    $.ajax({
        url: $btn.data('url'),
        type: 'POST',
        data: {
            voyage_ids: $btn.attr('data-voyage-ids'),
            nb_places: $btn.data('nb-places'),
        },
        dataType: 'json',
        success: function (reponse) {
            $('#bandeau-notification')
                .removeClass('alert-cericar-idle alert-success alert-warning alert-danger alert-info')
                .addClass('alert-' + reponse.type)
                .text(reponse.message);

            if (reponse.success) {
                if (reponse.placesRestantes <= 0) {
                    $badge.removeClass('bg-success bg-warning').addClass('bg-danger').text('Complet');
                    $carte.addClass('card-complet');
                } else {
                    $badge.text(reponse.placesRestantes + ' place(s) dispo');
                }

                $btn.replaceWith('<span class="badge bg-success">Réservé</span>');
            } else {
                $btn.prop('disabled', false);
            }
        },
        error: function () {
            $('#bandeau-notification')
                .removeClass('alert-cericar-idle alert-success alert-warning alert-danger alert-info')
                .addClass('alert-danger')
                .text('Erreur serveur lors de la réservation.');
            $btn.prop('disabled', false);
        }
    });
});