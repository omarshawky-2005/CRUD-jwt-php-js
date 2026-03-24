<?php
require '../config/config.php';
require '../middleware/auth.php';

$result = $connect->query("SELECT * FROM tasks WHERE user_id='{$user['id']}'");

$tasks = [];

while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);
?>