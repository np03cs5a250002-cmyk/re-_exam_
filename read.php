
<?php

require_once 'connect.php';

// 1. SQL SELECT query
$sql = "SELECT * FROM students_project";

// 2. Prepare query
$stmt = $pdo->prepare($sql);

// 3. Execute query
$stmt->execute();

// 4. Fetch all student records
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Student Records</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Level</th>
            <th>Email</th>
            <th>Description</th>
        </tr>

        <?php foreach ($students as $student): ?>

            <tr>
                <td><?php echo htmlspecialchars($student['id']); ?></td>

                <td><?php echo htmlspecialchars($student['name']); ?></td>

                <td><?php echo htmlspecialchars($student['age']); ?></td>

                <td><?php echo htmlspecialchars($student['level']); ?></td>

                <td><?php echo htmlspecialchars($student['email']); ?></td>

                <td><?php echo htmlspecialchars($student['description']); ?></td>
            </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>
