
<?php

require_once 'connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Get form data
    $name = trim($_POST['name']);
    $age = $_POST['age'];
    $level = $_POST['level'];
    $email = trim($_POST['email']);
    $description = trim($_POST['description']);

    // 2. SQL INSERT query
    $sql = "INSERT INTO students_project
            (name, age, level, email, description)
            VALUES (:name, :age, :level, :email, :description)";

    // 3. Prepare query
    $stmt = $pdo->prepare($sql);

    // 4. Execute query
    $stmt->execute([
        ':name' => $name,
        ':age' => $age,
        ':level' => $level,
        ':email' => $email,
        ':description' => $description
    ]);

    $message = "Student added successfully!";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h2>Add New Student</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Age:</label>
        <input type="number" name="age" required>

        <br><br>

        <label>Level:</label>
        <input type="number" name="level" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description"></textarea>

        <br><br>

        <button type="submit">Add Student</button>

    </form>

</body>
</html>
