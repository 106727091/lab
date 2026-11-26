<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "user");

if (!$conn) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name == "" || $password == "") {
        die("Please fill in all fields");
    }

    $sql = "SELECT * FROM user WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["username"] = $user["username"];

        header("Location: welcome.php");
        exit();

    } else {
        echo "Incorrect username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <form method="post">
        <div>
            <label for="name">Username</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password"
                name="password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <a href="signup.php">Create an account</a>
</body>
</html>
