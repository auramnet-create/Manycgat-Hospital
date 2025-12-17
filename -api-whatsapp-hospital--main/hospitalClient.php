<?php

function callHospitalAPI($endpoint) {

    $BASE_URL = "https://webservicesvr.hrsj.com.mx/test/api";
    $TOKEN = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1bmlxdWVfbmFtZSI6InJvb3QiLCJyb2xlIjoiU3lzdGVtYSIsImh0dHA6Ly9zY2hlbWFzLnhtbHNvYXAub3JnL3dzLzIwMDUvMDUvaWRlbnRpdHkvY2xhaW1zL3NpZCI6IjEiLCJuYmYiOjE3MTYyMjkyODIsImV4cCI6MjAzMTc2MjA4MiwiaWF0IjoxNzE2MjI5MjgyLCJpc3MiOiIqIiwiYXVkIjoiKiJ9.M7V7JRKpOmAz_JKmjhxTs0kmT53DtrVguRL6vR2kgJs";

    $url = $BASE_URL . $endpoint;

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $TOKEN",
            "Content-Type: application/json"
        ],
        CURLOPT_TIMEOUT => 10
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($httpCode !== 200) {
        return null;
    }

    return json_decode($response, true);
}
