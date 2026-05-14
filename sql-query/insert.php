<?php

$server = "localhost";
$user = "root";
$pass = "root";
$db = "mydb";

$connection = mysqli_connect($server, $user, $pass, $db);
    
if (!$connection) {
    die("connection failed :" .mysqli_connect_error() ) ;
}

$insert_sql = "INSERT INTO myguests (firstname, lastname, email) VALUES ('Dikshant', 'Joshi', 'dikshant.joshi.3@gmail.com'), ('Rupesh', 'Verma', 'rupeshverma.3@gmail.com'), ('Sandeep sir', 'prajapat', 'sandeep.prajapat.3@gmail.com')";

if (mysqli_query($connection, $insert_sql)) {
    echo "data inserted successfully.";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($connection);
}


?>