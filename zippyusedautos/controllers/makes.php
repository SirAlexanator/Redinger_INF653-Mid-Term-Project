<?php
require_once('../model/makes_db.php');

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

if ($action == 'list') {
    $makes = get_makes();
    include('../view/make_list.php');
}

if ($action == 'add') {
    add_make($_POST['make_name']);
    header('Location: ../controllers/makes.php');
}

if ($action == 'delete') {
    delete_make($_POST['make_id']);
    header('Location: ../controllers/makes.php');
}