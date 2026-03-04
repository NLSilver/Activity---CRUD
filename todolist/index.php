<?php 

include 'config.php'; 

?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>My To-Do List</h2>

<form action="add.php" method="POST" class="mb-3">
    <input type="text" name="task" class="form-control" placeholder="Enter new task" required>
    <button class="btn btn-primary mt-2">Add Task</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Task</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM tasks");

while($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['task'] ?></td>
        <td><?= $row['status'] ?></td>
        <td>
            <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
<?php } ?>

</table>

</body>
</html>