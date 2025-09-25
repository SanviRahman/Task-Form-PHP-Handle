<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$name = $email = $password = $gender = '';

function test($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name = test($_POST['name']);
    $email = test($_POST['email']);
    $password = test($_POST['password']);
    $gender = test($_POST['gender']);

    $response = [
        "status" => "success",
        "name" => $name,
        "email" => $email,
        "password" => $password,
        "gender" => $gender
    ];

    echo json_encode($response);
}

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    $response = [
        "status" => "success",
        "name" => "Shanto",
        "email" => "shanto@example.com",
        "password" => "123456",
        "gender" => "Male"
    ];

    echo json_encode($response);
}
