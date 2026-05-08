<?php
session_start();

?>
<header>
    <ul>
        <li><a href="index.php">Home</a></li>
        <?php
        if (isset($_SESSION['isUsersLoggedin'])) {
            echo '<li><a href="my-orders.php">My orders</a></li>';
        }
        ?>
        <li><a href="services.php">services</a></li>
        <?php
        if (isset($_SESSION['isUsersLoggedin'])) {
            echo '<li><a href="logout.php">logout</a></li>';
        } else {
            echo '<li><a href="login.php">login</a></li>';
        }
        
        ?>
    </ul>
</header>