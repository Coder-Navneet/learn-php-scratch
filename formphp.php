    <?php
    if (isset($_POST["submit"])) {
        echo "<h3>Form Data</h3>";
        echo "Name: " . $_POST['name'] . "<br>";
        echo "Mobile: " . $_POST['phone'] . "<br>";
        echo "Email: " . $_POST['youremail'] . "<br>";
        echo "Password: " . $_POST['password'] . "<br>";
        exit();
        
        header("location:form.php");
    }
    ?>