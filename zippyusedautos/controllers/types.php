<?php
require_once('../model/types_db.php');

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

if ($action == 'list') {
    $types = get_types();
    include('../view/type_list.php');
}

if ($action == 'add') {
    add_type($_POST['type_name']);
    header('Location: ../controllers/types.php');
}

if ($action == 'delete') {
    delete_type($_POST['type_id']);
    header('Location: ../controllers/types.php');
}