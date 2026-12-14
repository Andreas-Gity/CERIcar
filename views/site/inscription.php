<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Inscription — CERICar';
?>

<div class="row justify-content-center py-4">
    <div class="col-12 col-md-8 col-lg-6">
        <div id="zone-inscription" class="card card-voyage p-4">
            <h2 class="text-white fw-bold h4 mb-1">Créer un compte CERICar</h2>
            <p class="text-secondary small mb-4">Rejoignez la communauté pour réserver ou proposer vos trajets.</p>

            <?php $form = ActiveForm::begin([
                'id' => 'form-inscription',
                'action' => ['site/inscription'],
                'method' => 'post',
            ]); ?>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'prenom')->textInput([
                            'placeholder' => 'Ex : Jean',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'nom')->textInput([
                            'placeholder' => 'Ex : Dupont',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'pseudo')->textInput([
                            'placeholder' => 'Choisissez un pseudo',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'mail')->input('email', [
                            'placeholder' => 'jean.dupont@email.fr',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'pass')->passwordInput([
                            'placeholder' => '••••••••',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'pass_confirm')->passwordInput([
                            'placeholder' => '••••••••',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'permis')->textInput([
                            'placeholder' => 'Ex : 111222333444',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <?= $form->field($model, 'photo')->textInput([
                            'placeholder' => 'https://...',
                            'class' => 'form-control bg-white text-light border-secondary',
                        ]) ?>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <?= Html::submitButton('S\'inscrire', ['class' => 'cericar-nav-btn border-0 py-2']) ?>
                </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-3">
                <span class="text-secondary small">Déjà inscrit ?</span>
                <?= Html::a('Se connecter', ['/site/login'], ['class' => 'text-primary small fw-semibold text-decoration-none ms-1']) ?>
            </div>
        </div>
    </div>
</div>