<?php
namespace app\models;
use yii\db\ActiveRecord;

class MarqueVehicule extends ActiveRecord {
    public static function tableName() { 
        return 'fredouil.marquevehicule'; 
    }

    public function getVoyageRel(){
        return $this->hasMany(Voyage::class, ['idtypev' => 'id']);
    }
}

?>