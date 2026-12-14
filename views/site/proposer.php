<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProposerForm $model */
/** @var array $villes */
/** @var array $arrivees */
/** @var array $types */
/** @var array $marques */

$this->title = 'Proposer un trajet — CERICar';
?>

<div class="row justify-content-center py-4">
    <div class="col-12 col-md-9 col-lg-7">
        <div class="card card-voyage p-4">
            <h2 class="text-white fw-bold h4 mb-1">Proposer un nouveau trajet</h2>
            <p class="text-secondary small mb-4">Publiez votre itinéraire et partagez les frais avec d'autres étudiants.</p>

            <?php $form = ActiveForm::begin([
                'id' => 'form-proposer',
                'action' => ['site/proposer'],
                'method' => 'post',
            ]); ?>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'depart')->dropDownList($villes, [
                            'prompt' => '-- Choisir le départ --',
                            'class' => 'form-select bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'arrivee')->dropDownList($arrivees, [
                            'prompt' => '-- Choisir l\'arrivée --',
                            'class' => 'form-select bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <?= $form->field($model, 'heuredepart')->input('number', [
                            'min' => 0,
                            'max' => 23,
                            'placeholder' => 'Ex : 14',
                            'class' => 'form-control bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-4">
                        <?= $form->field($model, 'nbplacedispo')->input('number', [
                            'min' => 1,
                            'max' => 8,
                            'class' => 'form-control bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-4">
                        <?= $form->field($model, 'tarif')->input('number', [
                            'step' => '0.01',
                            'min' => '0.01',
                            'placeholder' => 'Ex : 0.15',
                            'class' => 'form-control bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <?= $form->field($model, 'nbbagage')->input('number', [
                            'min' => 0,
                            'max' => 5,
                            'value' => 1,
                            'class' => 'form-control bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-4">
                        <?= $form->field($model, 'idtypev')->dropDownList($types, [
                            'prompt' => '-- Type --',
                            'class' => 'form-select bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-4">
                        <?= $form->field($model, 'idmarquev')->dropDownList($marques, [
                            'prompt' => '-- Marque --',
                            'class' => 'form-select bg-white text-dark border-secondary',
                        ]) ?>
                    </div>
                </div>

                <div class="mt-2">
                    <?= $form->field($model, 'contraintes')->textInput([
                        'placeholder' => 'Ex : Non-fumeur, petits bagages uniquement, animaux acceptés...',
                        'class' => 'form-control bg-white text-dark border-secondary',
                    ]) ?>
                </div>

                <div class="d-grid mt-4">
                    <?= Html::submitButton('Publier le voyage', ['class' => 'cericar-nav-btn border-0 py-2']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>