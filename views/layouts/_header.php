<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;
use app\models\Internaute;

$i = Yii::$app->user->identity;
?>

<header id="cericar-header" class="cericar-header">
    <nav class="navbar navbar-expand-md navbar-dark">
        <div class="container-fluid px-4 px-lg-5">
            <?= Html::a(
                '<span>CERICar</span>',
                ['/site/index'],
                ['class' => 'cericar-brand text-decoration-none']
            ) ?>

            <button class="navbar-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#cericarNavbar"
                    aria-controls="cericarNavbar" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="cericarNavbar">
                <div class="navbar-nav ms-auto align-items-start align-items-md-center gap-3 gap-md-4 pt-3">
                    <?= Html::a('Accueil', ['/site/index'], ['class' => 'cericar-nav-link']) ?>
                    <?= Html::a('Rechercher', ['/site/recherche'], ['class' => 'cericar-nav-link']) ?>
                    
                    <?php if(Yii::$app->user->isGuest): ?>
                        <?= Html::a('Inscription', ['/site/inscription'], ['class' => 'cericar-nav-link']) ?>
                        <?= Html::a('Connexion', ['/site/login'], ['class' => 'cericar-nav-btn mt-1 mt-md-0']) ?>
                    <?php else: ?>
                        <?php if ($i->estConducteur()): ?>
                            <?= Html::a('Proposer un trajet', ['/site/proposer'], ['class' => 'cericar-nav-link']) ?>
                        <?php endif; ?>
                        <?= Html::a(
                            'Profil',
                            ['/site/profil'],
                            ['class' => 'cericar-nav-link text-white fw-bold fs-4']) ?>
                        <?= Html::a('Déconnexion', ['/site/logout'], [
                            'id' => 'btn-logout',
                            'class' => 'cericar-nav-btn mt-1 mt-md-0',]) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>