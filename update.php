<?php
require 'dbconfig.php';

$sql = "UPDATE grocery_items SET price = :price, stock = :stock WHERE item_id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([
  ':price' => 60.00,
  ':stock' => 120,
  ':id' => 1
]);

echo "Updated rows: " . $stmt->rowCount();
?>
