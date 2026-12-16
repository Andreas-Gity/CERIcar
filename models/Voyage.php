<?php
namespace app\models;
use yii\db\ActiveRecord;

class Voyage extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.voyage';
    }

    public static function getVoyagesByTrajetId($trajet_id)
    {
        return static::findAll(['trajet' => $trajet_id]);
    }

    public static function getVoyagesByConducteur($conducteur_id)
    {
        return static::findAll(['conducteur' => $conducteur_id]);
    }

    public function getMarqueRel() {
        return $this->hasOne(MarqueVehicule::class, ['id' => 'idmarquev']);
    }
    public function getTypeRel() {
        return $this->hasOne(TypeVehicule::class, ['id' => 'idtypev']);
    }
    public function getConducteurRel() {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }
    public function getTrajetRel(){
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }
    public function getReservationRel(){
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    public function estComplet(): bool{
        if ($this->placesRestantes <= 0){
            return true;
        } 
        else {
            return false;
        }
    }

    public function getCoutTotal($nbPersonnes = 1)
    {
        return $this->tarif * $nbPersonnes * $this->trajetRel->distance;
    }

    public function getPlacesReservees(): int
    {
        $total = 0;
        foreach ($this->reservationRel as $resa) {
            $total += $resa->nbplaceresa;
        }
        return $total;
    }

    public function getPlacesRestantes(): int
    {
        return max(0, $this->nbplacedispo - $this->getPlacesReservees());
    }

    public static function rechercherItineraires(
    string $depart, string $arrivee, int $nbVoyageurs,
    float $heureMin = 0, array $villesVisitees = []): array {
        if($depart === $arrivee){
            return [[]];
        }

        if(count($villesVisitees) >= 4){
                return [];
        }

        $villesVisitees[] = $depart;

        $prochaineVoyages = self::find()
            ->joinWith('trajetRel')
            ->with('conducteurRel')
            ->where(['trajet.depart' => $depart])
            ->andWhere(['not in', 'trajet.arrivee', $villesVisitees])
            ->andWhere(['>=', 'voyage.heuredepart', (int) ceil($heureMin)])
            ->all();
            
        $resultat = [];

        foreach ($prochaineVoyages as $v){
            /*
            if($v->getPlacesRestantes() < $nbVoyageurs){
                continue;
            }
            */

            $heureArrivee = $v->heuredepart + ($v->trajetRel->distance / 60);

            $sousVoyages = self::rechercherItineraires(
                $v->trajetRel->arrivee, $arrivee, $nbVoyageurs, 
                $heureArrivee, $villesVisitees);

            foreach ($sousVoyages as $chemin) {
                array_unshift($chemin, $v);
                $resultat[] = $chemin;
            }

        }

        return $resultat;
    }
}

?>