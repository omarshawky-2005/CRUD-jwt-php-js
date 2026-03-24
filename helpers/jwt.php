<?php

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function createJWT($payload, $secret = "SECRET_KEY") {
    $header = base64url_encode(json_encode(["alg"=>"HS256","typ"=>"JWT"]));
    $payload = base64url_encode(json_encode($payload));

    $signature = base64url_encode(
        hash_hmac("sha256", "$header.$payload", $secret, true)
    );

    return "$header.$payload.$signature";
}

function verifyJWT($jwt, $secret = "SECRET_KEY") {
    $parts = explode('.', $jwt);
    if(count($parts) !== 3) return false;

    list($header, $payload, $signature) = $parts;

    $valid = base64url_encode(
        hash_hmac("sha256", "$header.$payload", $secret, true)
    );

    if ($valid !== $signature) return false;

    return json_decode(base64_decode($payload), true);
}
?>