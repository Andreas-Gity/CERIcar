<?php

namespace app\models;

use yii\base\Model;

class RechercheForm extends Model
{
    public $depart;
    public $arrivee;
    public $nbVoyageurs = 1;
    public $is_active = false;

    public function rules()
    {
        return [
            [['depart', 'arrivee', 'nbVoyageurs'], 'required', 'message' => 'Champ obligatoire'],
            [['depart', 'arrivee'], 'string', 'max' => 50],
            ['is_active', 'boolean'],
            ['nbVoyageurs', 'integer', 'min' => 1, 'max' => 12],
        ];
    }

   
}