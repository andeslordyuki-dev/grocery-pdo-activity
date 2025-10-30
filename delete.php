<?php
require 'dbconfig.php';

$sql = "DELETE FROM grocery_items WHERE item_id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => 5]); 

echo "Deleted rows: " . $stmt->rowCount();
?>
