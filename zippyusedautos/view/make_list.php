<!DOCTYPE html>
<html>
<body>
<h1>Makes</h1>

<form method="post" action="../controllers/makes.php">
    <input type="hidden" name="action" value="add">
    <input name="make_name" placeholder="New Make">
    <button>Add Make</button>
</form>

<table border="1" cellpadding="5">
<?php foreach ($makes as $make): ?>
<tr>
<td><?= $make['make_name'] ?></td>
<td>
<form method="post" action="../controllers/makes.php">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="make_id" value="<?= $make['make_id'] ?>">
    <button>Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>