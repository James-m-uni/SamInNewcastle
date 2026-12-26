<?php
//INSTALL CURL ON SERVER BEFORE USING SCRIPT OTHERWISE THIS WONT WORK
class Weather
{
    /*url for weather on the moor hill*/
    private string $url = 'https://api.open-meteo.com/v1/forecast?latitude=54.989025&longitude=-1.63458&hourly=temperature_2m&timezone=GMT';
    private $data = null;
    private string $latestWeatherDefinition = "";
    private function getApiData() : void
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url); /*add url to curl session*/
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); //indicate that return data should be stored in variable

        $apiResponse = curl_exec($ch);
        curl_close($ch);

        $this->data = json_decode($apiResponse, true);
        $this->latestWeatherDefinition = $this->data["hourly"]["time"][sizeof($this->data["hourly"]["time"])-1];
    }

    private function checkDataUpToDate(): void
    {
        if ($this->data === null) {
            $this->getApiData();
        }
        //check if current date is outside the current saved weather definitions
        if (
            (int) date("Y") > substr($this->latestWeatherDefinition, 0, 4) or //if the current year is outside
            (int) date("m") > substr($this->latestWeatherDefinition, 5, 2) or //current month
            (int) date("d") > substr($this->latestWeatherDefinition, 8, 2) //current day

        ) {$this->getApiData();}

    }

    public function returnWeatherData() {
        $this->checkDataUpToDate();
        $timeOfTempToGet = array_search((date("Y-m-d") . "T" . date("H") . ":00"), $this->data["hourly"]["time"]);
        return $this->data["hourly"]["temperature_2m"][$timeOfTempToGet];
    }
}