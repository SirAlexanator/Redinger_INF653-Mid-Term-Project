
<?php
require_once('../model/types_db.php');
$types = get_types();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        add_type($_POST['type_name']);
    } elseif (isset($_POST['delete'])) {
        delete_type($_POST['type_id']);
    }
    header('Location: types.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Types</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
</head>
<body>
<?php include('admin_menu.php'); ?>

<h1>Types</h1>

<form method="post">
    <input type="text" name="type_name" placeholder="New Type" required>
    <button type="submit" name="add">Add Type</button>
</form>

<table border="1" cellpadding="5">
<?php foreach ($types as $type): ?>
<tr>
    <td><?= $type['type_name'] ?></td>
    <td>
        <form method="post">
            <input type="hidden" name="type_id" value="<?= $type['type_id'] ?>">
            <button type="submit" name="delete">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>