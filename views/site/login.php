<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Connexion — CERICar';
?>

<div class="row justify-content-center py-4">
    <div class="col-12 col-md-6 col-lg-5">
        <div id="zone-login" class="card card-voyage p-4">
            <h2 class="text-white fw-bold h4 mb-1">Connexion</h2>
            <p class="text-secondary small mb-4">Accédez à votre espace pour réserver ou proposer un trajet.</p>

            <?php $form = ActiveForm::begin([
                'id' => 'form-login',
                'action' => ['site/login'],
                'method' => 'post',
            ]); ?>

                <?= $form->field($model, 'pseudo')->textInput([
                    'placeholder' => 'Votre pseudo',
                    'class' => 'form-control bg-white text-light border-secondary',
                    'autofocus' => true,
                ]) ?>

                <?= $form->field($model, 'pass')->passwordInput([
                    'placeholder' => '••••••••',
                    'class' => 'form-control bg-white text-light border-secondary',
                ]) ?>

                <div class="d-grid mt-4">
                    <?= Html::submitButton('Se connecter', ['class' => 'cericar-nav-btn border-0 py-2']) ?>
                </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-3">
                <span class="text-secondary small">Pas encore de compte ?</span>
                <?= Html::a('Créer un compte', ['/site/inscription'], ['class' => 'text-primary small fw-semibold text-decoration-none ms-1']) ?>
            </div>
        </div>
    </div>
</div>