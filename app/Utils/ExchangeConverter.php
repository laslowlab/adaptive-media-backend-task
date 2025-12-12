<?php

namespace App\Utils;

trait ExchangeConverter
{
    public function getRate(): mixed
    {
        $apiUrl = 'https://api.exchangerate-api.com/v4/latest/HUF';
        $responseJson = file_get_contents($apiUrl);
        $response = json_decode($responseJson);

        return $response->rates->EUR;
    }
}
