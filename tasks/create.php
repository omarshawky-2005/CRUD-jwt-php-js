<?php
require '../config/config.php';
require '../middleware/auth.php';

$data = json_decode(file_get_contents("php://input"), true);

$title = $data['title'];
$desc = $data['description'];

$connect->query("INSERT INTO tasks(title,description,user_id) VALUES('$title','$desc','{$user['id']}')");

echo json_encode(["message"=>"task created"]);
?>