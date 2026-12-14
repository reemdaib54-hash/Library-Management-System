<?php

// Connect to database
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get data from the form
    $name = $_POST["name"];
    $email = $_POST["email"];
    $department = $_POST["department"];
    $year_level = $_POST["year_level"];
    $password = $_POST["password"];

    // Encrypt password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // SQL query
    $sql = "INSERT INTO users
            (name, email, department, year_level, password)
            VALUES (?, ?, ?, ?, ?)";

    // Prepare query
    $stmt = mysqli_prepare($conn, $sql);

    // Bind values
    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $name,
        $email,
        $department,
        $year_level,
        $hashedPassword
    );

    // Execute query
    if (mysqli_stmt_execute($stmt)) {

        header("location: login.php");
        exit();

    } else {

        if (mysqli_errno($conn) == 1062) {

            $message = "This email is already registered.";

        } else {

            $message = "Registration failed.";

        }
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration - LMS</title>

    <link rel="stylesheet" href="register.css">

</head>

<body>

    <div class="form-container">

        <h2>Student Registration</h2>

        <p class="subtitle">Library Management System</p>

        <?php
        if (!empty($message)) {
            echo "<p class='message'>$message</p>";
        }
        ?>

        <form action="register.php" method="POST">

            <div class="input-group">

                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

            </div>

            <div class="input-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="input-group">

                <label>Department</label>

                <select name="department" required>

                    <option value="">Select Department</option>

                    <option value="CS">Computer Science</option>

                    <option value="IS">Information Systems</option>

                    <option value="SE">Software Engineering</option>

                </select>

            </div>

            <div class="input-group">

                <label>Year Level</label>

                <select name="year_level" required>

                    <option value="">Select Year</option>

                    <option value="1">Year 1</option>

                    <option value="2">Year 2</option>

                    <option value="3">Year 3</option>

                    <option value="4">Year 4</option>

                </select>

            </div>

            <div class="input-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    minlength="8" 
                    maxlength="20"
                    pattern="^(?=.*[A-Za-z]).{8,20}$"
                    placeholder="Create a password"
                    required
                >

            </div>

            <button type="submit" class="btn">

                Register

            </button>

            <div class="bottom-link">

                Already have an account?

                <a href="login.php">Login here</a>

            </div>

        </form>

    </div>

</body>

</html>