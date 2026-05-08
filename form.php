<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    // echo "<pre>";
    // print_r($_SERVER);
    // echo "<pre>";
    ?>
</head>
<body>
    <form action="formphp.php" method="post">   
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name">
        </div>
        <br>
        <div>
            <label for="mobile">Mobile</label>
            <input type="number" name="phone" id="mobile">
        </div>
        <br>
        <div>
            <label for="email">Email</label>
            <input type="email" name="youremail" id="email">
        </div>
        <br>
        <div>
            <label for="pass">Password</label>
            <input type="password" name="password" id="pass">
        </div>
        <br>
        <input type="submit" name="submit" value="Submit">
        <input type="reset" value="Reset">
        <a href="form.php"><button>Reset form</button></a>
    </form>
</body>

</html>