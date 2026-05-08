<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <?php
    if (isset($_POST['submit'])) {
        session_start();
        $_SESSION['email'] = $_POST['email'];
        $_SESSION['password'] = $_POST['password'];
        $_SESSION['isUsersLoggedin'] = true;
        header("Location: index.php");
    }
    ?>
</head>
<body>
<?php include 'header.php'; ?>
<form action="login.php" method="post">
    <input type="email" name="email" id="">
    <input type="password" name="password" id="">
    <input type="submit" name="submit" value="Submit">
</form>
</body>
</html>