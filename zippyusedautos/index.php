<?php
require_once('model/vehicles_db.php');
require_once('model/makes_db.php');
require_once('model/types_db.php');
require_once('model/classes_db.php');

// Get sort option (default: price)
$sort = $_GET['sort'] ?? 'price';

// Get filter type (only one at a time)
$filter_make = $_GET['make_id'] ?? null;
$filter_type = $_GET['type_id'] ?? null;
$filter_class = $_GET['class_id'] ?? null;

// Get vehicles
$vehicles = get_vehicles($sort, $filter_type, $filter_class, $filter_make);

// Get dropdown options
$makes = get_makes();
$types = get_types();
$classes = get_classes();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Zippy Used Autos</title>
    <link rel="stylesheet" type="text/css" href="css/styles.css">
</head>
<body>
<h1>Zippy Used Autos</h1>

<!-- Sort Links -->
<p>Sort by: 
    <a href="?sort=price">Price</a> | 
    <a href="?sort=year">Year</a>
</p>

<!-- Filter Dropdowns -->
<form method="get" action="">
    <label>Filter by Make:</label>
    <select name="make_id" onchange="this.form.submit()">
        <option value="">All Makes</option>
        <?php foreach ($makes as $make): ?>
            <option value="<?= $make['make_id'] ?>" <?= ($filter_make == $make['make_id']) ? 'selected' : '' ?>>
                <?= $make['make_name'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Filter by Type:</label>
    <select name="type_id" onchange="this.form.submit()">
        <option value="">All Types</option>
        <?php foreach ($types as $type): ?>
            <option value="<?= $type['type_id'] ?>" <?= ($filter_type == $type['type_id']) ? 'selected' : '' ?>>
                <?= $type['type_name'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Filter by Class:</label>
    <select name="class_id" onchange="this.form.submit()">
        <option value="">All Classes</option>
        <?php foreach ($classes as $class): ?>
            <option value="<?= $class['class_id'] ?>" <?= ($filter_class == $class['class_id']) ? 'selected' : '' ?>>
                <?= $class['class_name'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<!-- Vehicle Table -->
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Year</th>
        <th>Model</th>
        <th>Price</th>
        <th>Make</th>
        <th>Type</th>
        <th>Class</th>
    </tr>
    <?php foreach ($vehicles as $v): ?>
        <tr>
            <td><?= $v['year'] ?></td>
            <td><?= $v['model'] ?></td>
            <td>$<?= number_format($v['price'], 2) ?></td>
            <td><?= $v['make_name'] ?></td>
            <td><?= $v['type_name'] ?></td>
            <td><?= $v['class_name'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>