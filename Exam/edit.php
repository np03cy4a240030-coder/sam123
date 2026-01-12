<?php
include 'db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $update = $conn->prepare("UPDATE students SET name=?, email=?, pass=? WHERE id=?");
    $update->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['pass'],
        $id
    ]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>

<h2>Edit Book</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?= $student['name'] ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $student['email'] ?>" required><br><br>
    Book: <input type="text" name="Book" value="<?= $student['Book'] ?>" required><br><br>
    <button type="submit">Update</button>
</form>

</body>
</html>
