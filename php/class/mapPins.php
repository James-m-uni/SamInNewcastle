<?php
require __DIR__ . '/../database.php';
class mapPins
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    private array $threeDPinData;
    private array $photoSpotsData;
    private array $driveRouteData;

    private string $lastUpdateTimestamp;
    private function getMapPinDataFromDatabase() : void {
        /*if the last weather update was not today then get the data from the database again*/
        if ((date("Y") . date("m"). date("d")) != $this->lastUpdateTimestamp || $this->lastUpdateTimestamp == null) {
            /*get latest pin data from the server*/

            //////////////////////////
            //get 3d spot data first//
            //////////////////////////
            $statement = $this->pdo->query("SELECT * FROM 3dSpotMap");
            $this->threeDPinData = $statement->fetchAll(PDO::FETCH_ASSOC);

            //next get photospotdata
            $statement = $this->pdo->query("SELECT * FROM photoSpots");
            $this->photoSpotsData = $statement->fetchAll(PDO::FETCH_ASSOC);

            $statement = $this->pdo->query("SELECT * FROM driveRoutes");
            $this->driveRouteData = $statement->fetchAll(PDO::FETCH_ASSOC);

            //update the last update time definition
            $this->lastUpdateTimestamp = date("Y") . date("m") . date("d");
        }
    }

    private function getDriveRouteData(): array
    {//type2
        return $this->driveRouteData;
    }

    private function getPhotoSpotsData(): array
    {//type1
        return $this->photoSpotsData;
    }

    private function getThreeDPinData(): array
    { //type0
        return $this->threeDPinData;
    }

    public function getMapPinData(int $type) {
        if ($type < 0 || $type > 2) {return;}//erroneous data - reject
        if ($type == 0) {
            echo json_encode($this->getThreeDPinData());
        } elseif ($type == 1) {
            echo json_encode($this->getPhotoSpotsData());
        }elseif ($type == 2) {
            echo json_encode($this->getDriveRouteData());
        }
    }
}