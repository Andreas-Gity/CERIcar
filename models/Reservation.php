<?php
namespace app\models;
use yii\db\ActiveRecord;

class Reservation extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.reservation';
    }

    public static function getReservationsByVoyageId($voyage_id)
    {
        return static::findAll(['voyage' => $voyage_id]);
    }

    public static function getReservationsByVoyageurId($voyageur_id)
    {
        return static::findAll(['voyageur' => $voyageur_id]);
    }

    public function getVoyageRel(){
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    public function getVoyageurRel(){
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }

    public static function reserver(int $voyageId, int $voyageurId, int $nbPlaces): bool {
        $nextId = static::find()->max('id') + 1;

        $nouvRes = \Yii::$app->db->createCommand()->insert('fredouil.reservation', [
            'id'          => $nextId,
            'voyage'      => $voyageId,
            'voyageur'    => $voyageurId,
            'nbplaceresa' => $nbPlaces,
        ])->execute();

        return $nouvRes > 0;
    }
}

?>