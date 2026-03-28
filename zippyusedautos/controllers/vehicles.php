<?php
require_once('../model/vehicles_db.php');

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

if ($action == 'list') {
    $sort = $_GET['sort'] ?? 'price';
    $filter_type = $_GET['type_id'] ?? null;
    $filter_class = $_GET['class_id'] ?? null;
    $filter_make = $_GET['make_id'] ?? null;

    $vehicles = get_vehicles($sort, $filter_type, $filter_class, $filter_make);
    include('../view/vehicle_list.php');
}

if ($action == 'add_vehicle') {
    $year = $_POST['year'];
    $model = $_POST['model'];
    $price = $_POST['price'];
    $type_id = $_POST['type_id'];
    $class_id = $_POST['class_id'];
    $make_id = $_POST['make_id'];

    add_vehicle($year, $model, $price, $type_id, $class_id, $make_id);
    header('Location: ../admin/add_vehicle.php');
}

if ($action == 'delete') {
    $vehicle_id = $_POST['vehicle_id'];
    delete_vehicle($vehicle_id);
    header('Location: ../admin/index.php');
}