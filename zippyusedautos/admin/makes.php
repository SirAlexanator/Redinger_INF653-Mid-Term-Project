
<?php
require_once('../model/makes_db.php');
$makes = get_makes();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        add_make($_POST['make_name']);
    } elseif (isset($_POST['delete'])) {
        delete_make($_POST['make_id']);
    }
    header('Location: makes.php'); // refresh page
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Makes</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
</head>
<body>
<?php include('admin_menu.php'); ?>

<h1>Makes</h1>

<form method="post">
    <input type="text" name="make_name" placeholder="New Make" required>
    <button type="submit" name="add">Add Make</button>
</form>

<table border="1" cellpadding="5">
<?php foreach ($makes as $make): ?>
<tr>
    <td><?= $make['make_name'] ?></td>
    <td>
        <form method="post">
            <input type="hidden" name="make_id" value="<?= $make['make_id'] ?>">
            <button type="submit" name="delete">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>