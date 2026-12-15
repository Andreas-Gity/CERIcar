<?php

declare(strict_types=1);

namespace app\controllers;


use Yii;
use app\models\InscriptionForm;
use app\models\LoginForm;
use app\models\VotezBien;
use app\models\RechercheForm;
use app\models\ProposerForm;
use app\models\Trajet;
use app\models\Voyage;
use app\models\Reservation;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;
use yii\helpers\ArrayHelper;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'profil', 'proposer'],
                'rules' => [
                    [
                        'actions' => ['logout', 'profil', 'proposer'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {

        $model = new RechercheForm;

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionInscription()
    {
        if (!Yii::$app->user->isGuest && !Yii::$app->request->isAjax) {
            return $this->goHome();
        }

        $model = new InscriptionForm();

        if ($model->load(Yii::$app->request->post())) {
            $internaute = $model->inscrire();

            if ($internaute !== null) {
                return $this->asJson([
                    'success' => true,
                    'message' => 'Inscription réussie ! Bienvenue sur CERICar, ' . $internaute->pseudo . '.',
                    'type' => 'success',
                ]);
            }

            return $this->asJson([
                'success' => false,
                'message' => 'Erreur d\'inscription : ' . $premierMessage,
                'type' => 'danger',
            ]);
        }

        return $this->render('inscription', [
            'model' => $model,
        ]);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest && !Yii::$app->request->isAjax) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->login()) {
                $pseudo = Yii::$app->user->identity->pseudo;
                return $this->asJson([
                    'success' => true,
                    'message' => 'Bienvenue ' . $pseudo . ' ! Vous êtes maintenant connecté.',
                    'type' => 'success',

                ]);
            }

            return $this->asJson([
                'success' => false,
                'message' => 'Échec de la connexion : pseudo ou mot de passe incorrect.',
                'type' => 'danger',
            ]);
        }

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        if (Yii::$app->request->isAjax) {
            return $this->asJson([
                'success' => true,
                'message' => 'Vous avez été déconnecté.',
                'type' => 'warning',
            ]);
        }

        return $this->render('index');
    }

    public function actionRecherche(){

        $model = new RechercheForm;

        if (Yii::$app->request->isAjax) {
            $trajet = null;
            $voyages = [];
            $message = 'Veuillez vérifier les champs saisis.';
            $type = 'warning';
            $check = false;

            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $check = (bool) $model->is_active;
                $trajet = Trajet::getTrajet($model->depart, $model->arrivee);
                $nbVoyageurs = (int) $model->nbVoyageurs;

                //direct d'abord
                if ($trajet !== null) {
                    $directs = Voyage::getVoyagesByTrajetId($trajet->id);
                    foreach ($directs as $v) {
                    $voyages[] = [$v];
                    }
                }
                
                //correspondances ensuite
                if ($check) {
                    $itineraires = Voyage::rechercherItineraires($model->depart, $model->arrivee, $nbVoyageurs, 0, []);
                    foreach ($itineraires as $itin) {
                        if (count($itin) > 1) {
                            $voyages[] = $itin;
                        }
                    }
                }

                if (count($voyages) > 0) {
                    $message = count($voyages) . ' voyage(s) trouvé(s) pour ' . $model->depart . ' -> ' . $model->arrivee . '.';
                    $type = 'success';
                } 
                else {
                    $message = 'Recherche terminée : aucun voyage disponible.';
                    $type = 'warning';
                }
            }

            return $this->asJson([
                'html' => $this->renderAjax('_resultats', [
                    'model' => $model,
                    'trajet' => $trajet,
                    'voyages' => $voyages,
                ]),
                'message' => $message,
                'type' => $type,
                'check' => $check,
            ]);
    }

        return $this->render('recherche', [
            'model' => $model,
        ]);
    }

    public function actionReserver()
    {
        if (Yii::$app->user->isGuest) {
            return $this->asJson([
                'success' => false,
                'message' => 'Vous devez être connecté pour réserver un trajet.',
                'type'    => 'danger',
            ]);
        }

        $voyageIds = explode(',', (string) Yii::$app->request->post('voyage_ids', ''));
        $nbPlaces = (int) Yii::$app->request->post('nb_places', 1);
        $userId   = (int) Yii::$app->user->id;
        $placesMin = 10000;

        foreach($voyageIds as $vid){
            $voyage = Voyage::findOne($vid);
            $placesRestantes = $voyage->getPlacesRestantes();

            if ($voyage === null || $nbPlaces < 1 || $placesRestantes < $nbPlaces) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Voyage introuvable ou nombre de places invalide.',
                    'type'    => 'danger',
                ]);
            }

            $placesMin = min($placesMin, $placesRestantes - $nbPlaces);

            if (!Reservation::reserver((int) $vid, $userId, $nbPlaces)) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Erreur lors de l\'enregistrement de la réservation.',
                    'type'    => 'danger',
                ]);
            }
        }

        return $this->asJson([
            'success'         => true,
            'message'         => 'Réservation confirmée (' . $nbPlaces . ' place(s)) ! Retrouvez ce trajet dans votre profil.',
            'type'            => 'success',
            'placesRestantes' => $placesMin,
        ]);

        
    }

    public function actionProfil(){
        $user = Yii::$app->user->identity;

        $reservations = $user->getMesReservations()
            ->with(['voyageRel.trajetRel', 'voyageRel.conducteurRel'])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        if($user->estConducteur()){
        $voyagesProposes = $user->getVoyagesProposes()
                ->with(['trajetRel', 'reservationRel.voyageurRel'])
                ->orderBy(['id' => SORT_DESC])
                ->all();
        }
        else{
            $voyagesProposes = [];
        }

        return $this->render('profil', [
            'user' => $user,
            'reservations' => $reservations,
            'voyagesProposes' => $voyagesProposes,
        ]);
    }

    public function actionProposer(){
        $user = Yii::$app->user->identity;

        if (!$user || !$user->estConducteur()) {
            if (Yii::$app->request->isAjax) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Vous devez avoir renseigné un numéro de permis pour proposer un trajet.',
                    'type'    => 'danger',
                ]);
            }
            return $this->redirect(['site/index']);
        }

        $model = new ProposerForm();

        if ($model->load(Yii::$app->request->post())) {
            $resultat = $model->proposer((int) $user->id);
            return $this->asJson([
                'success' => $resultat['success'],
                'message' => $resultat['message'],
                'type'    => $resultat['type'],
            ]);
        }

        $departs = Trajet::find()->select('depart')->distinct()->orderBy('depart')->column();
        $arrivees = Trajet::find()->select('arrivee')->distinct()->orderBy('arrivee')->column();

        $types = Yii::$app->db->createCommand('SELECT id, typev FROM fredouil.typevehicule ORDER BY typev')->queryAll();
        $marques = Yii::$app->db->createCommand('SELECT id, marquev FROM fredouil.marquevehicule ORDER BY marquev')->queryAll();

        return $this->render('proposer', [
            'model'   => $model,
            'villes'  => array_combine($departs, $departs),
            'arrivees'=> array_combine($arrivees, $arrivees),
            'types'   => ArrayHelper::map($types, 'id', 'typev'),
            'marques' => ArrayHelper::map($marques, 'id', 'marquev'),
        ]);
    }
}