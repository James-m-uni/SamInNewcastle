<?php
//get data from api and format

require_once "../php/api/Weather.php";

$weatherObj = new Weather();
$data = $weatherObj->getApiData();

echo json_encode($data);