<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Internaute $user */
/** @var app\models\Reservation[] $reservations */
/** @var app\models\Voyage[] $voyagesProposes */

$this->title = 'Mon Profil — CERICar';
$photoUrl = $user->photo;
?>

<div class="py-4">

    <div class="card card-voyage p-4 mb-4">
        <div class="d-flex flex-column flex-md-row gap-3">
            <div class="gap-3">
                <img src="<?= Html::encode($photoUrl) ?>"
                     alt="Photo de profil"
                     class="rounded-circle border border-secondary object-fit-cover">
                <div>
                    <div class="d-flex gap-2">
                        <h1 class="h4 text-white fw-bold mb-0">
                            <?= Html::encode($user->prenom . ' ' . $user->nom) ?>
                        </h1>
                        <span class="badge bg-info">@<?= Html::encode($user->pseudo) ?></span>
                        <?php if ($user->estConducteur()): ?>
                            <span class="badge bg-success">Conducteur</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Voyageur</span>
                        <?php endif; ?>
                    </div>

                    <div class="text-secondary small mt-1">
                        E-mail : <span class="text-light"><?= Html::encode($user->mail) ?></span>
                        <?php if ($user->estConducteur()): ?>
                            <span class="mx-2"> | </span>
                            Permis n° <span class="text-light"><?= Html::encode($user->permis) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="d-flex mb-3">
        <h2 class="h5 text-white fw-bold mb-0">
            Mes réservations (<?= count($reservations) ?>)
        </h2>
    </div>

    <?php if (empty($reservations)): ?>
        <div class="card card-voyage p-4 text-center">
            <p class="text-secondary mb-3">Vous n'avez encore réservé aucun voyage.</p>
        </div>
    <?php else: ?>
        <?php foreach ($reservations as $resa): ?>
            <?php
            $v = $resa->voyageRel;
            $t = $v ? $v->trajetRel : null;
            if (!$v || !$t) {
                continue;
            }

            $prixTotal = $v->tarif * $t->distance * $resa->nbplaceresa;
            $departMinutes = ($v->heuredepart * 60) + $t->distance;
            $arriveeFormatee = sprintf('%dh%02d', floor($departMinutes / 60) % 24, $departMinutes % 60);
            ?>
            <div class="card card-voyage p-3 mb-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-md-5">
                        <div class="fw-bold fs-5 text-white">
                            <?= Html::encode($t->depart) ?>
                            <span class="text-primary mx-1">-></span>
                            <?= Html::encode($t->arrivee) ?>
                        </div>
                        <div class="text-secondary small mt-1">
                            Départ à <span class="text-light"><?= Html::encode($v->heuredepart) ?>h</span>
                             | Arrivée estimée à <span class="text-primary"><?= $arriveeFormatee ?></span>
                            (<?= Html::encode($t->distance) ?> km)
                        </div>
                        <div class="text-secondary small">
                            Conducteur : <span class="text-light fw-medium"><?= Html::encode($v->conducteurRel->pseudo ?? 'Inconnu') ?></span>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 text-md-center">
                        <?php if (!empty($v->contraintes)): ?>
                            <div class="small fw-bold">Contraintes</div>
                            <span class="text-light small"><?= Html::encode($v->contraintes) ?></span>
                        <?php else: ?>
                            <span class="text-secondary small fst-italic">Aucune contrainte</span>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-md-3 d-flex flex-row">
                        <div class="fw-bold fs-5 text-primary me-5">
                            <?= Html::encode($prixTotal) ?> €
                        </div>
                        <span class="badge bg-success">
                            <?= $resa->nbplaceresa ?> place<?= $resa->nbplaceresa > 1 ? 's' : '' ?> réservée<?= $resa->nbplaceresa > 1 ? 's' : '' ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>




    <?php if ($user->estConducteur()): ?>
        <div>
            <div class="mt-4 mb-3">
                <h2 class="h5 text-white fw-bold">
                    Mes voyages proposés (<?= count($voyagesProposes) ?>)
                </h2>
            </div>

           <?php if (!empty($voyagesProposes)): ?>
                <?php foreach ($voyagesProposes as $v): ?>
                    <?php
                    $t = $v->trajetRel;
                    if (!$t) {
                        continue;
                    }
                    $placesRestantes = $v->getPlacesRestantes();
                    $resasVoyage = $v->reservationRel;
                    ?>
                    <div class="card card-voyage p-3 mb-3">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-5">
                                <div class="fw-bold fs-5 text-white">
                                    <?= Html::encode($t->depart) ?>
                                    <span class="text-primary mx-1">-></span>
                                    <?= Html::encode($t->arrivee) ?>
                                </div>
                                <div class="text-secondary small mt-1">
                                    Départ à <span class="text-light"><?= Html::encode($v->heuredepart) ?>h</span>
                                    | Tarif : <span class="text-light"><?= Html::encode($v->tarif) ?> €/km</span>
                                    | Bagages max : <span class="text-light"><?= Html::encode($v->nbbagage) ?></span>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="small fw-bold mb-1">Passagers inscrits :</div>
                                <?php if (empty($resasVoyage)): ?>
                                    <span class="text-secondary small">Aucune réservation pour l'instant</span>
                                <?php else: ?>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php foreach ($resasVoyage as $r): ?>
                                            <span class="badge bg-dark border border-secondary text-light">
                                                <?= Html::encode($r->voyageurRel->pseudo) ?> (<?=$r->nbplaceresa ?> pl.)
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 col-md-3 align-items-center">
                                <?php if($placesRestantes > 0): ?>
                                    <span class="badge bg-success">
                                    <?= $placesRestantes ?> / <?= $v->nbplacedispo ?> place(s) libre(s)
                                    </span>
                                <?php else : ?>
                                    <span class="badge bg-danger">
                                    <?= $placesRestantes ?> / <?= $v->nbplacedispo ?> place libre
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>