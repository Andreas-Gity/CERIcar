<?php
namespace app\models;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class Internaute extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    //CONNEXION
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null){return null;}

    public function getId(){
        return $this->id;
    }

    public function getAuthKey(){return null;}

    public function validateAuthKey($authKey){return false;}

    public function validatePassword($password)
    {
        return $this->pass === sha1($password);
    }

    //RESTE
    public static function getUserByIdentifiant($id)
    {
        return static::findOne(['id' => $id]);
    }

    public static function getUserByPseudo($pseudo){
        return static::findOne(['pseudo' => $pseudo]);
    }

    public function getVoyagesProposes()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    public function getMesReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }

    public function estConducteur()
    {
        if ($this->permis !== ''){
            return true;
        }
    }
}

?>