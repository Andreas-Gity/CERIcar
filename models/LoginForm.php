<?php

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $pseudo;
    public $pass;

    private $_internaute = false;

    public function rules()
    {
        return [
            [['pseudo', 'pass'], 'required', 'message' => 'Ce champ est obligatoire.'],
            ['pass', 'validatePassword'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'pseudo' => 'Pseudo',
            'pass' => 'Mot de passe',
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $internaute = $this->getInternaute();
            if (!$internaute || !$internaute->validatePassword($this->pass)) {
                $this->addError($attribute, 'Pseudo ou mot de passe incorrect.');
            }
        }
    }

    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getInternaute());
        }
        return false;
    }

    public function getInternaute()
    {
        if ($this->_internaute === false) {
            $this->_internaute = Internaute::getUserByPseudo($this->pseudo);
        }
        return $this->_internaute;
    }
}