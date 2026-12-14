<?php

namespace app\models;

use Yii;
use yii\base\Model;

class ProposerForm extends Model
{
    public $depart;
    public $arrivee;
    public $heuredepart;
    public $nbplacedispo;
    public $tarif;
    public $nbbagage;
    public $idtypev;
    public $idmarquev;
    public $contraintes;

    public function rules()
    {
        return [
            [['depart', 'arrivee', 'heuredepart', 'nbplacedispo', 'tarif', 'nbbagage', 'idtypev', 'idmarquev'], 'required', 'message' => 'Ce champ est obligatoire.'],
            [['depart', 'arrivee', 'contraintes'], 'trim'],
            ['arrivee', 'compare', 'compareAttribute' => 'depart', 'operator' => '!=', 'message' => 'La ville d\'arrivée doit être différente de celle de départ.'],
            ['heuredepart', 'integer', 'min' => 0, 'max' => 23, 'message' => 'L\'heure doit être comprise entre 0 et 23.'],
            ['nbplacedispo', 'integer', 'min' => 1, 'max' => 8, 'message' => 'Entre 1 et 8 places maximum.'],
            ['nbbagage', 'integer', 'min' => 0, 'max' => 5, 'message' => 'Entre 0 et 5 bagages par voyageur.'],
            ['tarif', 'number', 'min' => 0.01, 'max' => 10, 'message' => 'Tarif invalide (en €/km).'],
            [['idtypev', 'idmarquev'], 'integer'],
            ['contraintes', 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'depart'       => 'Ville de départ *',
            'arrivee'      => 'Ville d\'arrivée *',
            'heuredepart'  => 'Heure de départ (0h - 23h) *',
            'nbplacedispo' => 'Nombre de places proposées *',
            'tarif'        => 'Tarif (€ par km / voyageur) *',
            'nbbagage'     => 'Bagages autorisés par voyageur *',
            'idtypev'      => 'Type de véhicule *',
            'idmarquev'    => 'Marque du véhicule *',
            'contraintes'  => 'Contraintes / Informations (optionnel)',
        ];
    }

    public function proposer(int $conducteurId)
    {
        if (!$this->validate()) {
            return [
                'success' => false, 
                'message' => 'Un ou plusieurs attributs ne respectent pas les règles.',
                'type' => 'danger'];
        }

        $trajet = Trajet::getTrajet($this->depart, $this->arrivee);
        if ($trajet === null) {
            return [
                'success' => false, 
                'message' => 'Aucun trajet répertorié entre ' . $this->depart . ' et ' . $this->arrivee . '.',
                'type' => 'warning'];
        }

        $nextId = (int) Voyage::find()->max('id') + 1;
        if(empty($this->contraintes)){
            $this->contraintes = '';
        }

        $nouvVoyage = Yii::$app->db->createCommand()->insert('fredouil.voyage', [
            'id'           => $nextId,
            'conducteur'   => $conducteurId,
            'trajet'       => $trajet->id,
            'idtypev'      => $this->idtypev,
            'idmarquev'    => $this->idmarquev,
            'tarif'        => $this->tarif,
            'nbplacedispo' => $this->nbplacedispo,
            'nbbagage'     => $this->nbbagage,
            'heuredepart'  => $this->heuredepart,
            'contraintes'  => $this->contraintes,
        ])->execute();

        if ($nouvVoyage > 0) {
            return [
                'success' => true, 
                'message' => 'Votre trajet ' . $trajet->depart . ' → ' . $trajet->arrivee . ' a bien été publié !',
                'type' => 'success'];
        }

        return [
            'success' => false, 
            'message' => 'Erreur lors de l\'enregistrement du voyage.',
            'type' => 'danger'];
    }
}