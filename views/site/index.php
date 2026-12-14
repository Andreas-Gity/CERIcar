<?php
/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'CERICar — Le covoiturage simple et rapide';
?>

<div class="row align-items-center g-4 py-3 mb-4">
    <div class="col-12 col-md-6">
        <span class="badge-hero mb-2 ">Covoiturage étudiant & longue distance</span>
        <h1 class="display-6 fw-bold mb-3">
            Partagez la route, <span class="text-primary">divisez les frais.</span>
        </h1>
        <p class="text-muted">
            Trouvez un trajet direct en quelques secondes parmi des centaines de départs partout en France. Simple, économique et sans prise de tête.
        </p>
    </div>

    <div class="col-12 col-md-6">
        <?= Html::img('@web/images/cov.png', [
            'alt' => 'Voyage en voiture sur la route',
            'class' => 'img-fluid hero-image',
        ]) ?>
    </div>
</div>

<!-- Formulaire de recherche -->
<?= $this->render('recherche', [
    'model' => $model,
]) ?>