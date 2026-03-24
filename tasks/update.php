<?php
require '../config/config.php';
require '../middleware/auth.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$title = $data['title'];

$connect->query("UPDATE tasks SET title='$title' WHERE id='$id' AND user_id='{$user['id']}'");

echo json_encode(["message"=>"updated"]);
?>