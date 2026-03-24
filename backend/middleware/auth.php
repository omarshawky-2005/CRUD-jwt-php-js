<?php


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
require_once '../helpers/jwt.php';

header("Content-Type: application/json");

$headers = getallheaders();

if (!isset($headers['Authorization'])) {
    echo json_encode(["message" => "no token"]);
    exit();
}

$token = str_replace("Bearer ", "", $headers['Authorization']);
$user = verifyJWT($token);

if (!$user) {
    echo json_encode(["message" => "invalid token"]);
    exit();
}
?>