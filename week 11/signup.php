<?php
$conn = mysqli_connect("localhost", "root", "", "user");

if (!$conn) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $email = filter_var(
        trim($_POST["email"] ?? ""),
        FILTER_SANITIZE_EMAIL
    );

    if ($name == "" || $password == "" || $email == "") {
        die("Please fill in all fields");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address");
    }

    $hashed_password = password_hash(
        $password, PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO user (username, password, email)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sss", $name, $hashed_password, $email
    );

    try {
        mysqli_stmt_execute($stmt);
        header("Location: login.php");
        exit();
    } catch (mysqli_sql_exception $e) {
        echo "Signup failed. Please use another username.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
</head>
<body>
    <h1>Signup</h1>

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

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <button type="submit">Signup</button>
    </form>

    <a href="login.php">Already have an account? Login</a>
</body>
</html>
