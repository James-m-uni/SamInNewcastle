<?php
//INSTALL CURL ON SERVER BEFORE USING SCRIPT OTHERWISE THIS WONT WORK
class Weather
{
    /*url for weather on the moor hill*/
    private $url = 'https://api.open-meteo.com/v1/forecast?latitude=54.989025&longitude=-1.63458&hourly=temperature_2m&timezone=GMT';
    public function getApiData()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url); /*add url to curl session*/
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); //indicate that return data should be stored in variable

        $apiResponse = curl_exec($ch);
        curl_close($ch);

        return json_decode($apiResponse, true);
    }
}