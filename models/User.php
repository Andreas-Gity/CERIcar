<?php
namespace app\models;

use Yii;
use app\models\MyUsers;

class User extends \yii\base\BaseObject implements \yii\web\IdentityInterface
{
    public $id;
    public $username;
    public $password;
    public $authKey;
    public $accessToken;

    /**
     * Recherche un utilisateur par son ID en interrogeant MyUsers
     */
    public static function findIdentity($id)
    {
        $dbUser = MyUsers::findOne($id);
        if ($dbUser) {
            return new static([
                'id' => $dbUser->id,
                'username' => $dbUser->identifiant,
                'password' => $dbUser->motpasse,
            ]);
        }
        return null;
    }

    /**
     * Recherche un utilisateur par son identifiant
     */
    public static function findByUsername($username)
    {
        $dbUser = MyUsers::findOne(['identifiant' => $username]);
        if ($dbUser) {
            return new static([
                'id' => $dbUser->id,
                'username' => $dbUser->identifiant,
                'password' => $dbUser->motpasse,
            ]);
        }
        return null;
    }

    /**
     * Vérification du mot de passe saisi dans le formulaire
     */
    public function validatePassword($password)
    {
        return $this->password === sha1($password);
    }

    public static function findIdentityByAccessToken($token, $type = null) { return null; }
    public function getId() { return $this->id; }
    public function getAuthKey() { return $this->authKey; }
    public function validateAuthKey($authKey) { return $this->getAuthKey() === $authKey; }
}