<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    $cookie_name = "username";
    $cookie_value = "John Doe";
    setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
    ?>
</head>
<body>
    <?php
    if (isset($_COOKIE[$cookie_name])) {
        echo "Cookie '".$cookie_name."' is set!<br>";
        echo "Value is '".$cookie_value."'";
    } else {
        echo "Cookie ".$cookie_name." is not set!";
    }
    
    ?>
</body>
</html>