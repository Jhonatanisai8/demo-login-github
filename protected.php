<?php

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Dotenv\Dotenv;

include './vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

function getUser()
{
    if (!isset($_COOKIE['access_token'])) {
        return false;
    }

    $apiURL = "https://api.github.com/user";
    $cliente = new Client();
    try {
        $response = $cliente->get($apiURL, [
            'headers' => [
                'Authorization' => 'Bearer ' . $_COOKIE['access_token'],
                'Accept' => 'application/json',
            ]
        ]);
        if ($response->getStatusCode() == 200) {
            return json_decode($response->getBody()->getContents());
        }
        return false;
    } catch (\Throwable $th) {
        return false;
    }
}

$user = false;
$user = getUser();
var_dump($user);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina Protegida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex align-items-center justify-content-center min-vh-100">
        <?php if (!empty($user)) : ?>
        <?php else : ?>
            <div class="alert alert-danger">Autenticacion Requirida</div>
            <br>
            <a href="signin.php" class="btn btn-primary btn-lg">Ir a Login</a>
        <?php endif; ?>
    </div>
</body>

</html>
