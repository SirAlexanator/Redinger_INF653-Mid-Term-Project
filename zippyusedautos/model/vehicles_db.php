<?php
require_once('database.php');

function get_vehicles($sort='price', $type=null, $class=null, $make=null) {
    global $db;
    $query = "SELECT v.*, m.make_name, t.type_name, c.class_name 
              FROM vehicles v
              JOIN makes m ON v.make_id = m.make_id
              JOIN types t ON v.type_id = t.type_id
              JOIN classes c ON v.class_id = c.class_id";
    
    $conditions = [];
    if ($type) $conditions[] = "v.type_id = $type";
    if ($class) $conditions[] = "v.class_id = $class";
    if ($make) $conditions[] = "v.make_id = $make";
    
    if ($conditions) $query .= " WHERE " . implode(' AND ', $conditions);
    
    $query .= " ORDER BY v.$sort DESC";

    return $db->query($query);
}

function add_vehicle($year, $model, $price, $type_id, $class_id, $make_id) {
    global $db;
    $query = "INSERT INTO vehicles (year, model, price, type_id, class_id, make_id)
              VALUES (:year, :model, :price, :type_id, :class_id, :make_id)";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':year', $year);
    $stmt->bindValue(':model', $model);
    $stmt->bindValue(':price', $price);
    $stmt->bindValue(':type_id', $type_id);
    $stmt->bindValue(':class_id', $class_id);
    $stmt->bindValue(':make_id', $make_id);
    $stmt->execute();
}

function delete_vehicle($vehicle_id) {
    global $db;
    $query = "DELETE FROM vehicles WHERE vehicle_id = :vehicle_id";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':vehicle_id', $vehicle_id);
    $stmt->execute();
}