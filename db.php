<?php
$servername = "localhost";
$username = "root";
$password = "root";

// Create connection
$conn = new mysqli($servername, $username, $password);
try {
    // Check connection
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

    // Create database
    $sql = "CREATE DATABASE myDB";
    if ($conn->query($sql) === TRUE) {
    echo "Database created successfully";
    } else {
    echo "Error creating database: " . $conn->error;
    }
} catch (\Throwable $th) {
    //throw $th;
    echo $th->getMessage();
    if ($th->getMessage() == "Can't create database 'mydb'; database exists") {
        echo "Database is already exist, no more exucution left.";
    }
}

// Close connection
$conn->close();
?>
