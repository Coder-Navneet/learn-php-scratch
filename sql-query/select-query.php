<?php

$server = "localhost";
$user = "root";
$pass = "root";
$db = "mydb";

$connection = mysqli_connect($server, $user, $pass, $db);

if (!$connection) {
    die("connection failed :" .mysqli_connect_error() ) ;
}

$sql = "SELECT * FROM myguests WHERE firstname='Sandeep sir' OR firstname='Dikshant'";

$res = mysqli_query($connection, $sql);

// echo "<pre>";
// print_r($res);
// echo "<pre>";
if (mysqli_num_rows($res) > 0) {
    echo "<table border='1' borderspacing='10'> <thead> <tr> <th>ID</th> <th>Name</th> <th>Email ID</th> </tr> </thead> <tbody>";
    $sr = 1;
    while ($value = mysqli_fetch_assoc($res)) {
        echo "<tr> <td>".$sr.".</td> <td>".$value['firstname']." ".$value['lastname']."</td> <td>".$value['email']."</td> </tr>";
        // echo "id: ".$value['id'].", Name: ".$value['firstname']." ".$value['lastname']."!</br>";
        $sr += 1;
    }
    echo "</tbody></table>";
} else {
    echo "No data found.";
}


?>