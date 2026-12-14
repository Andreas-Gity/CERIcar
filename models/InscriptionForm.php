<?php

namespace app\models;

use Yii;
use yii\base\Model;

class InscriptionForm extends Model
{
    public $pseudo;
    public $pass;
    public $pass_confirm;
    public $nom;
    public $prenom;
    public $mail;
    public $permis;
    public $photo;

    public function rules()
    {
        return [
            [['pseudo', 'pass', 'pass_confirm', 'nom', 'prenom', 'mail'], 'required', 'message' => 'Ce champ est obligatoire.'],
            [['pseudo', 'nom', 'prenom', 'mail', 'photo'], 'trim'],
            ['mail', 'email', 'message' => 'Adresse e-mail invalide.'],
            ['pseudo', 'unique', 'targetClass' => Internaute::class, 'targetAttribute' => 'pseudo', 'message' => 'Ce pseudo est déjà utilisé.'],
            ['mail', 'unique', 'targetClass' => Internaute::class, 'targetAttribute' => 'mail', 'message' => 'Cette adresse e-mail est déjà enregistrée.'],
            ['pass', 'string', 'min' => 4, 'tooShort' => 'Le mot de passe doit contenir au moins 4 caractères.'],
            ['pass_confirm', 'compare', 'compareAttribute' => 'pass', 'message' => 'Les deux mots de passe ne correspondent pas.'],
            ['permis', 'integer', 'min' => 1, 'max' => 999999999999, 'message' => 'Numéro de permis invalide (12 chiffres max).', 'tooBig' => 'Le numéro de permis ne doit pas dépasser 12 chiffres.'],
            ['photo', 'url', 'defaultScheme' => 'https', 'message' => 'Veuillez saisir une URL valide.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'pseudo' => 'Pseudo *',
            'pass' => 'Mot de passe *',
            'pass_confirm' => 'Confirmer le mot de passe *',
            'nom' => 'Nom *',
            'prenom' => 'Prénom *',
            'mail' => 'Adresse e-mail *',
            'permis' => 'Numéro de permis (optionnel, requis pour conduire)',
            'photo' => 'Lien vers une photo de profil (optionnel)',
        ];
    }

    public function inscrire()
    {
        if (!$this->validate()) {
            return null;
        }

        $nextId =  Internaute::find()->max('id') + 1;

        $nouvInternaute = Yii::$app->db->createCommand()->insert('fredouil.internaute', [
            'id'     => $nextId,
            'pseudo' => $this->pseudo,
            'pass'   => sha1($this->pass),
            'nom'    => $this->nom,
            'prenom' => $this->prenom,
            'mail'   => $this->mail,
            'permis' => !empty($this->permis) ? (int) $this->permis : null,
            'photo'  => !empty($this->photo) ? $this->photo : 'https://img.icons8.com/user',
        ])->execute();

        if ($nouvInternaute > 0) {
            $internaute = Internaute::getUserByPseudo($this->pseudo);
            if ($internaute !== null) {
                Yii::$app->user->login($internaute);
                return $internaute;
            }
        }

        return null;
    }
}