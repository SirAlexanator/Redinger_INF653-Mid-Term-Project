
<?php
require_once('../model/vehicles_db.php');
$vehicles = get_vehicles(); // default sort by price
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Vehicles</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
</head>
<body>
<?php include('admin_menu.php'); ?>

<h1>Admin - Vehicles</h1>

<table border="1" cellpadding="5">
<tr>
    <th>Year</th>
    <th>Model</th>
    <th>Price</th>
    <th>Make</th>
    <th>Type</th>
    <th>Class</th>
    <th>Action</th>
</tr>
<?php foreach ($vehicles as $v): ?>
<tr>
    <td><?= $v['year'] ?></td>
    <td><?= $v['model'] ?></td>
    <td>$<?= number_format($v['price'], 2) ?></td>
    <td><?= $v['make_name'] ?></td>
    <td><?= $v['type_name'] ?></td>
    <td><?= $v['class_name'] ?></td>
    <td>
        <form method="post" action="../controllers/vehicles.php">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="vehicle_id" value="<?= $v['vehicle_id'] ?>">
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>