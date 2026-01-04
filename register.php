<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['add_student'])) {

    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $table_name = "students";

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO $table_name (student_id, full_name, password_hash)
            VALUES (?, ?, ?)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id, $name, $hashedPassword]);
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        die("Unable to add student due to database error: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Name: <input type="text" name="name" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="add_student">Add Student</button>
</form>

</body>
</html>
<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['add_student'])) {

    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $table_name = "students";

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO $table_name (student_id, full_name, password_hash)
            VALUES (?, ?, ?)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id, $name, $hashedPassword]);
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        die("Unable to add student due to database error: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Name: <input type="text" name="name" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="add_student">Add Student</button>
</form>

</body>
</html>
