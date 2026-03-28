<?php
require_once('../model/classes_db.php');

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

if ($action == 'list') {
    $classes = get_classes();
    include('../view/class_list.php');
}

if ($action == 'add') {
    add_class($_POST['class_name']);
    header('Location: ../controllers/classes.php');
}

if ($action == 'delete') {
    delete_class($_POST['class_id']);
    header('Location: ../controllers/classes.php');
}