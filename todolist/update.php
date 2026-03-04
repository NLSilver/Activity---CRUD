<?php
include 'config.php';

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $task = $_POST['task'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE tasks 
                SET task='$task', status='$status' 
                WHERE id=$id");
    header("Location: index.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM tasks WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Task</h2>

<form method="POST">
    <input type="text" name="task" class="form-control mb-2" value="<?= $row['task'] ?>" required>

    <select name="status" class="form-control mb-2">
        <option value="pending" <?= $row['status']=='pending'?'selected':'' ?>>Pending</option>
        <option value="completed" <?= $row['status']=='completed'?'selected':'' ?>>Completed</option>
    </select>

    <button name="update" class="btn btn-success">Update</button>
</form>

</body>
</html>