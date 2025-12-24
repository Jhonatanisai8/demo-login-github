<?php

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Dotenv\Dotenv;

include './vendor/autoload.php';

function exchangeCodeForToken($data, $apiURL)
{
    $client = new Client();
    try {
        $response = $client->post($apiURL, [
            'form_params' => $data,
            'headers' => [
                'Accept' => 'application/json',
            ]
        ]);
        if ($response->getStatusCode() == 200) {
            return json_decode($response->getBody()->getContents(), true);
        }
        return false;
    } catch (\Throwable $th) {
        return false;
    }
}

if (isset($_GET['error']) || !isset($_GET['code'])) {
    echo "Error during authentication.";
    exit();
}


$authCode = $_GET['code'];
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
// var_dump($authCode);
$data = [
    'client_id' => $_ENV['CLIENTE_GITHUB_ID'],
    'client_secret' => $_ENV['CLIENTE_GITHUB_SECRET'],
    'code' => $authCode,
];

$apiURL = "https://github.com/login/oauth/access_token";
$tokenData = exchangeCodeForToken($data, $apiURL);
if ($tokenData === false) {
    exit("Eerror al obtener el token");
}

if (isset($tokenData['error'])) {
    exit("Error de autenticación: " . $tokenData['error']);
}

if (isset($tokenData['access_token'])) {
    setcookie("access_token", $tokenData['access_token'], time() + 2592000, "/", "", false, true);
    header("Location: protected.php");
    exit();
}

// var_dump($tokenData);
