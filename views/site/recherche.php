<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use app\models\RechercheForm;

$model = $model ?? new RechercheForm();
$voyages = $voyages ?? [];
$rechercheEffectuee = $rechercheEffectuee ?? false;

if ($rechercheEffectuee) {
    $this->title = 'Rechercher un voyage - CERICar';
}
?>

<!--FORMULAIRE-->
<div class="card card-voyage p-4 mb-4">
    <?php $form = ActiveForm::begin([
        'id' => 'form-recherche',
        'action' => ['site/recherche'],
        'method' => 'post',
        'options' => ['class' => 'row g-3 align-items-end'],
    ]); ?>

        <h2 class="h5 fw-bold mb-4 col-12 col-md-10">
        Recherchez votre prochain voyage :
        </h2>

        <div class="col-12 col-md-2 mt-3">
            <?= $form->field($model, 'is_active')
                ->checkbox([
                    'uncheck' => 0, 
                    'label' => 'Activer les correspondances',
                    'labelOptions' => ['class' => 'form-label fw-semibold']]) 
            ?>
        </div>

        <div class="col-12 col-md-4">
            <?= $form->field($model, 'depart', ['options' => ['class' => 'mb-0']])
                ->label('Départ', ['class' => 'form-label fw-semibold'])
            ?>
        </div>

        <div class="col-12 col-md-4">
            <?= $form->field($model, 'arrivee', ['options' => ['class' => 'mb-0']])
                ->label('Arrivée', ['class' => 'form-label fw-semibold'])
            ?>
        </div>

        <div class="col-6 col-md-2">
            <?= $form->field($model, 'nbVoyageurs', ['options' => ['class' => 'mb-0']])
                ->label('Voyageurs', ['class' => 'form-label fw-semibold'])
                ->input('number') ?>
        </div>

        <div class="col-6 col-md-2 d-grid">
            <?= Html::submitButton('Rechercher', ['class' => 'btn text-white border-white']) ?>
        </div>

    <?php ActiveForm::end(); ?>
</div>

<!--RÉSULTATS-->
<div id="resultats-voyages"></div>