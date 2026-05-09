<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = 5;
    $b = "navneet";
    function add($a, $b){
        return($a+$b);
    }
    try {
        echo add($a, $b);
    } catch (\Throwable $th) {
        //throw $th;
        echo 'Error :'. $th->getMessage();
    }
    ?>
</body>
</html>