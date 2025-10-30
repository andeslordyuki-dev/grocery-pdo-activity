<?php
require 'dbconfig.php';

$sql = "INSERT INTO grocery_items (item_name, category, price, stock)
        VALUES (:item_name, :category, :price, :stock)";
$stmt = $conn->prepare($sql);

$params = [
  ':item_name' => 'Bread',
  ':category' => 'Bakery',
  ':price' => 45.00,
  ':stock' => 30
];

$stmt->execute($params);

echo "Record inserted. New ID: " . $conn->lastInsertId();
?>
