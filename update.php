
<?php

require_once 'connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Get form data
    $id = $_POST['id'];
    $column = $_POST['column'];
    $value = trim($_POST['value']);

    // 2. Allowed columns
    $allowedColumns = ['name', 'age', 'level', 'email', 'description'];

    // 3. Check selected column
    if (in_array($column, $allowedColumns)) {

        // 4. SQL UPDATE query
        $sql = "UPDATE students_project
                SET $column = :value
                WHERE id = :id";

        // 5. Prepare query
        $stmt = $pdo->prepare($sql);

        // 6. Execute query
        $stmt->execute([
            ':value' => $value,
            ':id' => $id
        ]);

        $message = "Record updated successfully!";

    } else {
        $message = "Invalid column selected!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
</head>
<body>

    <h2>Update Student Information</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Student ID:</label>
        <input type="number" name="id" required>

        <br><br>

        <label>Select Column:</label>

        <select name="column" required>
            <option value="">Select Column</option>
            <option value="name">Name</option>
            <option value="age">Age</option>
            <option value="level">Level</option>
            <option value="email">Email</option>
            <option value="description">Description</option>
        </select>

        <br><br>

        <label>New Value:</label>
        <input type="text" name="value" required>

        <br><br>

        <button type="submit">Update Student</button>

    </form>

</body>
</html>
