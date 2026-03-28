<?php
require_once('../model/vehicles_db.php');
require_once('../model/makes_db.php');
require_once('../model/types_db.php');
require_once('../model/classes_db.php');

// Get dropdown options
$makes = get_makes();
$types = get_types();
$classes = get_classes();

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $year = $_POST['year'];
    $model = $_POST['model'];
    $price = $_POST['price'];
    $make_id = $_POST['make_id'];
    $type_id = $_POST['type_id'];
    $class_id = $_POST['class_id'];

    add_vehicle($year, $model, $price, $type_id, $class_id, $make_id);

    $message = "Vehicle added successfully!";
}
?>
<?php include('admin_menu.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle - Admin</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
</head>
<body>
<h1>Add Vehicle</h1>

<?php if (!empty($message)) echo "<p style='color:green;'>$message</p>"; ?>

<form method="post" action="">
    <label>Year:</label>
    <input type="number" name="year" required><br><br>

    <label>Model:</label>
    <input type="text" name="model" required><br><br>

    <label>Price:</label>
    <input type="number" name="price" step="0.01" required><br><br>

    <label>Make:</label>
    <select name="make_id" required>
        <option value="">Select Make</option>
        <?php foreach ($makes as $make): ?>
            <option value="<?= $make['make_id'] ?>"><?= $make['make_name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Type:</label>
    <select name="type_id" required>
        <option value="">Select Type</option>
        <?php foreach ($types as $type): ?>
            <option value="<?= $type['type_id'] ?>"><?= $type['type_name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Class:</label>
    <select name="class_id" required>
        <option value="">Select Class</option>
        <?php foreach ($classes as $class): ?>
            <option value="<?= $class['class_id'] ?>"><?= $class['class_name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Add Vehicle</button>
</form>


</body>
</html>