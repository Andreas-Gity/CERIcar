<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var app\models\RechercheForm $model */
/** @var app\models\Trajet|null $trajet */
/** @var app\models\Voyage[] $voyages */

?>

<div id="bloc-resultats-ajax">
    <?php if (!empty($voyages)): ?>
        <div class="mb-3 align-items-center">
            <h2 class="h4 mb-0">
                Résultats pour <?= Html::encode($model->depart) ?> -> <?= Html::encode($model->arrivee) ?>
                <?php if ($trajet !== null): ?>
                </br></br><span class="text-secondary small fs-5">Distance direct : <?= Html::encode($trajet->distance) ?> km</span>
                <?php endif; ?>
            </h2>
        </div>

        
        <?php foreach ($voyages as $itineraire): ?>
            <?php
            $premier = $itineraire[0];
            $dernier = end($itineraire);
            $nbEtapes = count($itineraire);

            $prixTotal = 0;
            $distanceTotale = 0;
            $placesMin = PHP_INT_MAX;
            $idsVoyages = [];
            $estMonTrajet = false;

            foreach ($itineraire as $segment) {
                $prixTotal += $segment->tarif * $segment->trajetRel->distance * $model->nbVoyageurs;
                $distanceTotale += $segment->trajetRel->distance;
                $placesMin = min($placesMin, $segment->getPlacesRestantes());
                $idsVoyages[] = $segment->id;

                if (!Yii::$app->user->isGuest && $segment->conducteur === Yii::$app->user->id) {
                    $estMonTrajet = true;
                }
            }

            $placesRestantes = $placesMin;
            $estComplet = ($placesRestantes <= 0);

            $arriveeMinutes = ($dernier->heuredepart * 60) + $dernier->trajetRel->distance;
            $arriveeFormatee = sprintf('%dh%02d', floor($arriveeMinutes / 60) % 24, $arriveeMinutes % 60);
            ?>


            <?php if($nbEtapes == 1): ?>
                <div class="card card-voyage p-3 mb-3 ">
                    <div class="row align-items-center g-3">

                        <!-- Colonne GAUCHE-->
                        <div class="col-12 col-md-4">
                            <div class="fw-bold fs-5 text-white">
                                Départ à <?= Html::encode($premier->heuredepart) ?>h
                                <span>-></span>
                                Arrivée à <?= Html::encode($arriveeFormatee) ?>
                            </div>
                            <div class="text-secondary small mt-1">
                                Conducteur : <span class="text-light fw-medium"><?= Html::encode($premier->conducteurRel->pseudo ?? 'Inconnu') ?></span>
                            </div>
                        </div>

                        <!-- Colonne MILIEU-->
                        <div class="col-12 col-md-4 text-md-center">
                            <div class=" fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                Contraintes
                            </div>
                            <?php if (!empty( $premier->contraintes)): ?>
                                <span class="text-light small"><?= Html::encode($premier->contraintes) ?></span>
                            <?php else: ?>
                                <span class="text-secondary small">Aucune contrainte</span>
                            <?php endif; ?>
                        </div>

                        <!-- Colonne DROITE -->
                        <div class="col-12 col-md-4 d-flex flex-row flex-md-column gap-2">
                            <div class="fw-bold fs-4 text-primary">
                                <?= Html::encode($prixTotal) ?> €
                                <span class="text-secondary fs-6 fw-normal">total (<?= Html::encode($premier->tarif) ?>€/km)</span>
                            </div>

                            <?php if ($estComplet): ?>
                                <span class="badge bg-danger badge-places">Complet</span>
                            <?php elseif ($model->nbVoyageurs > $placesRestantes): ?>
                                <span class="badge bg-warning badge-places">Seulement <?= $placesRestantes ?> place(s) dispo</span>
                            <?php else: ?>
                                <span class="badge bg-success badge-places"><?= $placesRestantes ?> place(s) dispo</span>

                                <?php if ($estMonTrajet): ?>
                                    <span class="badge bg-secondary mt-1">Votre trajet</span>
                                <?php elseif (!Yii::$app->user->isGuest): ?>
                                    <button type="button"
                                            class="cericar-nav-btn mt-1 btn-reserver"
                                            data-url="<?= Url::to(['/site/reserver']) ?>"
                                            data-voyage-ids="<?= $premier->id ?>"
                                            data-nb-places="<?= $model->nbVoyageurs ?>">
                                            Réserver (<?= $model->nbVoyageurs ?> place<?= $model->nbVoyageurs > 1 ? 's' : '' ?>)
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>



            <?php elseif ($nbEtapes > 1): ?>
                <div class="card card-voyage p-3 mb-3">
                    <div class="row align-items-center g-3">

                        <div class="col-12 col-md-4">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div class="fw-bold fs-5 text-white">
                                    Départ à <?= Html::encode($premier->heuredepart) ?>h
                                    <span>-></span>
                                    Arrivée à <?= Html::encode($arriveeFormatee) ?>
                                </div>
                                <span class="badge bg-info text-dark">
                                    <?= $nbEtapes - 1 ?> correspondance<?= ($nbEtapes - 1) > 1 ? 's' : '' ?>
                                </span>
                            </div>

                            <div class="text-secondary small mt-1">
                                Distance totale : <span class="text-light"><?= Html::encode($distanceTotale) ?> km</span>
                            </div>

                            <ul class="list-unstyled small text-secondary mt-2 mb-0 ps-2 border-start border-primary">
                                <?php foreach ($itineraire as $etape): ?>
                                    <li>
                                        <?= Html::encode($etape->trajetRel->depart) ?> -> <?= Html::encode($etape->trajetRel->arrivee) ?>
                                        (<?= Html::encode($etape->heuredepart) ?>h, conducteur <span class="text-light"><?= Html::encode($etape->conducteurRel->pseudo ?? 'Inconnu') ?></span>)
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="col-12 col-md-4 text-md-center">
                            <div class="text-secondary fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                Contraintes
                            </div>
                            <div class="small text-light">
                                <?php foreach ($itineraire as $etape): ?>
                                    <div>
                                        <span class="text-secondary"><?= Html::encode($etape->trajetRel->depart) ?> -> <?= Html::encode($etape->trajetRel->arrivee) ?> :</span>
                                        <?= !empty($etape->contraintes) ? Html::encode($etape->contraintes) : '<span class="text-secondary">Aucune</span>' ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>


                        <div class="col-12 col-md-4 d-flex flex-row flex-md-column gap-2">
                            <div class="fw-bold fs-4 text-primary">
                                <?= Html::encode($prixTotal) ?> €
                                <span class="text-secondary fs-6 fw-normal">total</span>
                            </div>

                            <?php if ($estComplet): ?>
                                <span class="badge bg-danger badge-places">Complet</span>
                            <?php elseif ($model->nbVoyageurs > $placesRestantes): ?>
                                <span class="badge bg-warning badge-places">Seulement <?= $placesRestantes ?> place(s) dispo</span>
                            <?php else: ?>
                                <span class="badge bg-success badge-places"><?= $placesRestantes ?> place(s) dispo</span>

                                <?php if (!Yii::$app->user->isGuest): ?>
                                    <?php if ($estMonTrajet): ?>
                                        <span class="badge bg-secondary mt-1">Votre trajet</span>
                                    <?php else: ?>
                                        <button type="button"
                                                class="cericar-nav-btn mt-1 btn-reserver"
                                                data-url="<?= Url::to(['/site/reserver']) ?>"
                                                data-voyage-ids="<?= implode(',', $idsVoyages) ?>"
                                                data-nb-places="<?= $model->nbVoyageurs ?>">
                                            Réserver (<?= $model->nbVoyageurs ?> place<?= $model->nbVoyageurs > 1 ? 's' : '' ?>)
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>  
        <?php endforeach; ?>
    <?php endif; ?>
</div>