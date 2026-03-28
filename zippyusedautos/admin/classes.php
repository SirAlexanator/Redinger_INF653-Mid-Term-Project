
<?php
require_once('../model/classes_db.php');
$classes = get_classes();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        add_class($_POST['class_name']);
    } elseif (isset($_POST['delete'])) {
        delete_class($_POST['class_id']);
    }
    header('Location: classes.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Classes</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
</head>
<body>
<?php include('admin_menu.php'); ?>

<h1>Classes</h1>

<form method="post">
    <input type="text" name="class_name" placeholder="New Class" required>
    <button type="submit" name="add">Add Class</button>
</form>

<table border="1" cellpadding="5">
<?php foreach ($classes as $class): ?>
<tr>
    <td><?= $class['class_name'] ?></td>
    <td>
        <form method="post">
            <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">
            <button type="submit" name="delete">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>