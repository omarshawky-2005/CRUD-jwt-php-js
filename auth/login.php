<?php
require '../config/config.php';
require '../helpers/jwt.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'];
$password = $data['password'];

$result = $connect->query("SELECT * FROM users WHERE username='$username'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $token = createJWT([
            "id" => $user['id'],
            "username" => $user['username']
        ]);

        echo json_encode([
            "message" => "login success",
            "token" => $token
        ]);
    } else {
        echo json_encode(["message" => "wrong password"]);
    }
} else {
    echo json_encode(["message" => "user not found"]);
}
?>