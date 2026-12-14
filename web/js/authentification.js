function afficherNotification(message, type) {
    $('#bandeau-notification')
        .removeClass('alert-cericar-idle alert-success alert-warning alert-danger alert-info')
        .addClass('alert-' + type)
        .text(message);
}

$(document).on('beforeSubmit', '#form-login', function (e) {
    e.preventDefault();
    let $form = $(this);

    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        success: function (res) {
            afficherNotification(res.message, res.type);

            if (res.success) {
                setTimeout(function () {
                    window.location.href = window.location.pathname + '?r=site/index';
                }, 600);        
            }
        },
        error: function () {
            afficherNotification('Erreur serveur lors de la connexion.', 'danger');
        }
    });

    return false;
});

$(document).on('click', '#btn-logout', function (e) {
    e.preventDefault();

    $.ajax({
        url: $(this).attr('href'),
        type: 'POST',
        dataType: 'json',
        success: function (res) {
            afficherNotification(res.message, res.type);

            if (res.success) {
                setTimeout(function () {
                    window.location.href = window.location.pathname + '?r=site/index';
                }, 600); 
            }
        },
        error: function () {
            afficherNotification('Erreur lors de la déconnexion.', 'danger');
        }
    });
});

$(document).on('beforeSubmit', '#form-inscription', function (e) {
    e.preventDefault();
    let $form = $(this);

    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        success: function (res) {
            afficherNotification(res.message, res.type);

            if (res.success) {
                setTimeout(function () {
                    window.location.href = window.location.pathname + '?r=site/index';
                }, 600); 
            }
        },
        error: function () {
            afficherNotification('Erreur serveur lors de l\'inscription.', 'danger');
        }
    });

    return false;
});


$(document).on('beforeSubmit', '#form-proposer', function (e) {
    e.preventDefault();
    let $form = $(this);

    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        success: function (res) {
            afficherNotification(res.message, res.type);

            if (res.success) {
                setTimeout(function () {
                    window.location.href = window.location.pathname + '?r=site/profil';
                }, 900);
            }
        },
        error: function () {
            afficherNotification('Erreur serveur lors de la publication du trajet.', 'danger');
        }
    });

    return false;
});