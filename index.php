<?php
session_start();

if (isset($_GET['logout'])) {
    unset($_SESSION['user']);
    session_destroy();
    header("Location: ./");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Discuss Project</title>
    <?php include('./client/commonFiles.php'); ?>
</head>
<body>

<?php
include('./client/header.php');

if (isset($_GET['signup']) && !isset($_SESSION['user']['username'])) {

    include('./client/signup.php');

} elseif (isset($_GET['login']) && !isset($_SESSION['user']['username'])) {

    include('./client/login.php');

} elseif (isset($_GET['ask']) && isset($_SESSION['user']['username'])) {

    include('./client/ask.php');

} else {

    // Home page
}
?>

</body>
</html>