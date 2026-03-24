<?php


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}
require '../config/config.php';
require '../middleware/auth.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];

$connect->query("DELETE FROM tasks WHERE id='$id' AND user_id='{$user['id']}'");

echo json_encode(["message"=>"deleted"]);
?>