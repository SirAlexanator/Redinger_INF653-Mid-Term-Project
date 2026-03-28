<!DOCTYPE html>
<html>
<body>
<h1>Types</h1>

<form method="post" action="../controllers/types.php">
    <input type="hidden" name="action" value="add">
    <input name="type_name">
    <button>Add Type</button>
</form>

<table>
<?php foreach ($types as $type): ?>
<tr>
<td><?= $type['type_name'] ?></td>
<td>
<form method="post" action="../controllers/types.php">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="type_id" value="<?= $type['type_id'] ?>">
    <button>Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>