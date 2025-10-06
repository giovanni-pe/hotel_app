<?php
require_once "url.php";
require_once __DIR__."/../../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__."/../../");
$dotenv->load();

//const base_url = URL::URL_LOCAL."/";
define('base_url', $_ENV['APP_URL'] . "/");

?>