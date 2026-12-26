<?php
//get data from api and format

require_once "../php/api/Weather.php";

$weatherObj = new Weather();
$data = $weatherObj->returnWeatherData();

echo json_encode($data);

