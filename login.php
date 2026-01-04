<?php

require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['login'])) {

    $student_id = $_POST['student_id'];
    $password = $_POST['password'];
    $table_name = "students";

    $sql = "SELECT * FROM $table_name WHERE student_id = ?";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();

        if ($student) {
            if (password_verify($password, $student['password_hash'])) {
                $_SESSION['logged_in'] = true;
                $_SESSION['student_name'] = $student['full_name'];

                header("Location: dashboard.php");
                exit;
            } else {
                echo "Invalid password!";
            }
        } else {
            echo "Invalid Student ID";
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="login">Login</button>
</form>

</body>
</html>
