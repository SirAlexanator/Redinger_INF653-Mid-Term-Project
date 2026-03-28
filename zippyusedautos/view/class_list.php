<!DOCTYPE html>
<html>
<body>
<h1>Classes</h1>

<form method="post" action="../controllers/classes.php">
    <input type="hidden" name="action" value="add">
    <input name="class_name">
    <button>Add Class</button>
</form>

<table>
<?php foreach ($classes as $class): ?>
<tr>
<td><?= $class['class_name'] ?></td>
<td>
<form method="post" action="../controllers/classes.php">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">
    <button>Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>