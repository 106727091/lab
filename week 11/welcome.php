<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>

    <h1>
        Welcome, 
        <?php echo htmlspecialchars($_SESSION["username"]); ?>!
    </h1>

    <a href="profile.php">View My Profile</a>

</body>
</html>
