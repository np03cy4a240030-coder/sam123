<?php
include 'db.php';

$stmt = $conn->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book List</title>
</head>
<body>

<h2>Student List</h2>
<a href="add.php">Add Book</a>
<br><br>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Loyalty percentage</th>
    <th>Book</th>
    <th>Action</th>
</tr>

<?php foreach ($samsad as $samsad): ?>
<tr>
    <td><?= $samsad['id'] ?></td>
    <td><?= $samsad['name'] ?></td>
    <td><?= $samsad['email'] ?></td>
    <td><?= $samsad['Book'] ?></td>
    <td>
        <a href="edit.php?id=<?= $student['id'] ?>">✏ Edit</a> |
        <a href="delete.php?id=<?= $student['id'] ?>" onclick="return confirm('Delete this student?')">🗑 Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
