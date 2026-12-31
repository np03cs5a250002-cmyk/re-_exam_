
<?php

require_once 'connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Get student ID
    $id = $_POST['id'];

    // 2. SQL DELETE query
    $sql = "DELETE FROM students_project WHERE id = :id";

    // 3. Prepare query
    $stmt = $pdo->prepare($sql);

    // 4. Execute query
    $stmt->execute([
        ':id' => $id
    ]);

    // 5. Check whether a record was deleted
    if ($stmt->rowCount() > 0) {
        $message = "Student deleted successfully!";
    } else {
        $message = "Student not found!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Student</title>
</head>
<body>

    <h2>Delete Student</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Student ID:</label>
        <input type="number" name="id" required>

        <br><br>

        <button type="submit">Delete Student</button>

    </form>

</body>
</html>
