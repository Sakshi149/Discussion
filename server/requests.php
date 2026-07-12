<?php
session_start();
include("../common/db.php");

if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    $user = $conn->prepare("
        INSERT INTO users (username, email, password, address)
        VALUES (?, ?, ?, ?)
    ");

    $user->bind_param("ssss", $username, $email, $password, $address);

    if ($user->execute()) {

        $_SESSION["user"] = [
            "username" => $username,
            "email" => $email,
            "address" => $address
        ];

        header("Location: /discuss");
        exit();
    } else {
        echo "New user not registered";
    }

} elseif (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $username="";

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows==1) {

        foreach($result as $row){
            $username=$row['username'];
        }
        echo $username;
        $_SESSION["user"] = [
            "username" => $username,
            "email" => $email
        ];

        header("Location: /discuss");
        exit();
    } else {
        echo "New user not registered";
    }
}   elseif (isset($_POST['ask'])){
        print_r($_POST);
        print_r($_SESSION);
}