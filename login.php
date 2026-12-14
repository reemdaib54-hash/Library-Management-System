<?php
session_start();
include "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $row["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["email"] = $row["email"];
            $_SESSION["role"] = $row["role"];

            // توجيه كل مستخدم إلى صفحته حسب دوره
            if ($row["role"] === "Admin") {
                header("Location: admin.php");
            } elseif ($row["role"] === "Librarian") {
                header("Location: librarian.php");
            } else {
                header("Location: search.php");
            }
            exit();
        } else {
            $message = "Wrong password";
            $messageType = "error";
        }

    } else {
        $message = "User not found";
        $messageType = "error";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="login-container">

        <h2>Login</h2>

        <?php
        if (!empty($message)) {
            $color = ($messageType == "success") ? "green" : "red";
            echo "<p style='color: $color; font-weight: bold;'>$message</p>";
        }
        ?>

        <form method="POST" action="login.php">

            <div class="input-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@mail.com"
                    required
                >
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8" 
                    maxlength="20"
                    pattern="^(?=.*[A-Za-z]).{8,20}$"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit">Enter</button>

        </form>

        <div class="register-link">
            You don't have an account?
            <a href="register.php">Create new account</a>
        </div>

    </div>

</body>
</html>
