<?php
$current_page = basename($_SERVER['PHP_SELF']);
$menu_items = [
    'index.php' => 'Vehicles',
    'makes.php' => 'Makes',
    'types.php' => 'Types',
    'classes.php' => 'Classes',
    'add_vehicle.php' => 'Add Vehicle'
];
?>

<nav style="margin-bottom:20px;">
<?php foreach ($menu_items as $file => $label): ?>
    <?php if ($file != $current_page): ?>
        <a href="<?= $file ?>"><?= $label ?></a> | 
    <?php else: ?>
        <?= $label ?> | 
    <?php endif; ?>
<?php endforeach; ?>
</nav>