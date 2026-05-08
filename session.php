<?php
// Resume the session
session_start();
$_SESSION["favcolor"] = "green";
$_SESSION["favanimal"] = "cat";
?>

<!DOCTYPE html>
<html>
<body>

<?php
// Output session variables that were set on previous page
if(isset($_SESSION["favcolor"]) || isset($_SESSION['favanimal'])) {
  echo "Favorite color is " . $_SESSION["favcolor"] . ".<br>";
  echo "Favorite animal is " . $_SESSION["favanimal"] . ".";
} else {
  echo "No session data found.";
}
?>

</body>
</html>